<?php

namespace App\Services;

use App\Models\SystemErrorLog;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Tizimda yuz bergan xatoliklarni (500, 403, 404, 419, 429) analitika bazasiga avtomatik yozish.
 * Bir xil xatolar fingerprint orqali guruhlanadi (occurrences_count oshadi) — jadval to'lib ketmaydi.
 */
class SystemErrorTracker
{
    private static bool $recording = false;

    /** Bot/skanerlar qidiradigan shovqinli 404 yo'llar — analitikani bulg'amasin. */
    private const IGNORED_404_FRAGMENTS = [
        'wp-login',
        'wp-admin',
        'wp-includes',
        'wp-content',
        'xmlrpc.php',
        '.env',
        '.git',
        '.svn',
        '.htaccess',
        '.ds_store',
        '.well-known/',
        'phpmyadmin',
        'cgi-bin',
        'vendor/phpunit',
        'favicon.ico',
        'apple-touch-icon',
        'package.json',
        'package-lock.json',
        'composer.json',
        'composer.lock',
        'config.json',
        'yarn.lock',
        '/administrator',
        '/admin.php',
        '/config.php',
        '/phpinfo',
        '/actuator',
        '/server-status',
        '/autodiscover',
        '/boaform',
        '/wlwmanifest',
        'firebase',
        'credentials',
        'terraform',
        'tfstate',
        'secret',
        'config.',
        'docker',
        'kube',
        'swagger',
        'graphql',
        'debug',
    ];

    /** Bot/skanerlar qidiradigan kengaytmalar (saytimizda bunday ochiq marshrutlar yo'q). */
    private const IGNORED_404_EXTENSIONS = [
        '.php', '.asp', '.aspx', '.jsp', '.sql', '.bak', '.backup', '.old', '.orig',
        '.ini', '.yml', '.yaml', '.env', '.log', '.sh', '.tar', '.gz', '.rar', '.7z',
        '.json', '.tfstate', '.key', '.pem', '.crt', '.conf', '.cfg', '.toml', '.lock',
        '.map', '.dist', '.example', '.db', '.sqlite', '.zip', '.xml', '.txt',
    ];

    /** Qidiruv va skaner botlari (404 analitikani to'ldirib yubormasligi uchun). */
    private const BOT_USER_AGENT_FRAGMENTS = [
        'googlebot',
        'bingbot',
        'yandex',
        'baiduspider',
        'duckduckbot',
        'slurp',
        'ahrefsbot',
        'semrushbot',
        'mj12bot',
        'dotbot',
        'bytespider',
        'petalbot',
        'gptbot',
        'claudebot',
        'applebot',
        'facebookexternalhit',
        'telegrambot',
        'twitterbot',
        'linkedinbot',
        'whatsapp',
        'python-requests',
        'go-http-client',
        'scrapy',
        'curl/',
        'wget/',
        'headlesschrome',
    ];

    public function record(Throwable $e, ?\Illuminate\Http\Request $explicitRequest = null): ?SystemErrorLog
    {
        if (self::$recording) {
            return null;
        }

        if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
            return null;
        }

        $statusCode = $this->resolveStatusCode($e);
        $request = $explicitRequest;
        if ($request === null && app()->bound('request') && (! app()->runningInConsole() || app()->runningUnitTests())) {
            $request = request();
        }
        $url = $request ? mb_substr($request->fullUrl(), 0, 500) : 'CLI';

        if ($statusCode === 404 && $this->shouldIgnore404($url, $request)) {
            return null;
        }

        // Faqat haqiqiy server xatolari (500+) hamda foydalanuvchiga ta'sir qiluvchi 403/404/419/429
        if ($statusCode < 500 && ! in_array($statusCode, [403, 404, 419, 429], true)) {
            return null;
        }

        if (! SystemErrorLog::schemaReady()) {
            return null;
        }

        self::$recording = true;

        try {
            $level = $statusCode >= 500
                ? SystemErrorLog::LEVEL_CRITICAL
                : SystemErrorLog::LEVEL_WARNING;

            $shortFile = $this->normalizeFile($e->getFile());
            $line = (int) $e->getLine();
            $method = $request ? strtoupper($request->method()) : 'CLI';
            $routeName = $request?->route()?->getName();
            $pathForFingerprint = $request ? $request->path() : 'cli';

            // 404/403/419/429 da path bo'yicha guruhlash; 500 da exception + fayl + qator bo'yicha
            $fingerprintSource = $statusCode >= 500
                ? $e::class.'|'.$shortFile.'|'.$line.'|'.$statusCode
                : $e::class.'|'.$statusCode.'|'.$method.'|'.mb_substr($pathForFingerprint, 0, 120);

            $fingerprint = sha1($fingerprintSource);
            $userId = $request?->user()?->id;
            $ip = $request?->ip();
            $userAgent = $request ? mb_substr((string) $request->userAgent(), 0, 300) : null;
            $deviceType = $this->detectDevice($userAgent);
            $message = mb_substr(trim($e->getMessage()) ?: class_basename($e), 0, 2000);
            $traceExcerpt = $statusCode >= 500 ? $this->buildTraceExcerpt($e) : null;
            $now = now();

            $existing = SystemErrorLog::query()
                ->where('fingerprint', $fingerprint)
                ->latest('last_seen_at')
                ->first();

            if ($existing) {
                $existing->forceFill([
                    'level' => $level,
                    'message' => $message,
                    'method' => $method,
                    'url' => $url,
                    'route_name' => $routeName ? mb_substr($routeName, 0, 150) : $existing->route_name,
                    'user_id' => $userId ?? $existing->user_id,
                    'ip_address' => $ip ?? $existing->ip_address,
                    'device_type' => $deviceType,
                    'user_agent' => $userAgent ?: $existing->user_agent,
                    'trace_excerpt' => $traceExcerpt ?: $existing->trace_excerpt,
                    'occurrences_count' => $existing->occurrences_count + 1,
                    'last_seen_at' => $now,
                    'is_resolved' => false,
                    'resolved_by' => null,
                    'resolved_at' => null,
                ])->save();

                return $existing;
            }

            $log = SystemErrorLog::create([
                'fingerprint' => $fingerprint,
                'level' => $level,
                'status_code' => $statusCode,
                'exception_class' => mb_substr($e::class, 0, 190),
                'message' => $message,
                'file' => mb_substr($shortFile, 0, 255),
                'line' => $line,
                'trace_excerpt' => $traceExcerpt,
                'method' => $method,
                'url' => $url,
                'route_name' => $routeName ? mb_substr($routeName, 0, 150) : null,
                'user_id' => $userId,
                'ip_address' => $ip,
                'device_type' => $deviceType,
                'user_agent' => $userAgent ?: null,
                'occurrences_count' => 1,
                'first_seen_at' => $now,
                'last_seen_at' => $now,
                'is_resolved' => false,
            ]);

            $this->pruneIfNeeded();

            return $log;
        } catch (Throwable) {
            // Xatoni yozishning o'zi hech qachon qo'shimcha xato keltirib chiqarmasin
            return null;
        } finally {
            self::$recording = false;
        }
    }

    private function resolveStatusCode(Throwable $e): int
    {
        if ($e instanceof HttpExceptionInterface) {
            return $e->getStatusCode();
        }
        if ($e instanceof AuthorizationException) {
            return 403;
        }
        if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
            return 404;
        }
        if ($e instanceof TokenMismatchException) {
            return 419;
        }
        if ($e instanceof ThrottleRequestsException) {
            return 429;
        }

        return 500;
    }

    private function shouldIgnore404(string $url, ?\Illuminate\Http\Request $request): bool
    {
        if ($this->isBotProbeUrl($url) || $this->isCrawlerRequest($request)) {
            return true;
        }

        // Kirgan foydalanuvchilar duch kelgan real 404 sahifalar har doim yoziladi.
        if (! $request || $request->user() !== null) {
            return false;
        }

        // Mehmonlar (avtorizatsiyasiz) uchun fayl kengaytmali so'rovlar (.json, .backup va h.k.)
        // hamda sayt ichidan kelmagan (same-site Referer'siz) to'g'ridan-to'g'ri 404 skanerlar o'tkazib yuboriladi.
        $path = (string) (parse_url($url, PHP_URL_PATH) ?? '');
        if ($path !== '' && preg_match('/\.[a-z0-9]{1,12}$/i', $path) === 1) {
            return true;
        }

        $referer = trim((string) $request->headers->get('referer', ''));
        $refererHost = $referer !== '' ? strtolower((string) (parse_url($referer, PHP_URL_HOST) ?? '')) : '';
        $currentHost = strtolower((string) $request->getHost());

        return $refererHost === '' || $refererHost !== $currentHost;
    }

    private function isBotProbeUrl(string $url): bool
    {
        $lower = strtolower($url);
        foreach (self::IGNORED_404_FRAGMENTS as $fragment) {
            if (str_contains($lower, $fragment)) {
                return true;
            }
        }

        $path = strtolower((string) (parse_url($url, PHP_URL_PATH) ?? ''));
        foreach (self::IGNORED_404_EXTENSIONS as $ext) {
            if (str_ends_with($path, $ext)) {
                return true;
            }
        }

        return false;
    }

    private function isCrawlerRequest(?\Illuminate\Http\Request $request): bool
    {
        if (! $request) {
            return false;
        }

        $ua = strtolower((string) $request->userAgent());
        if ($ua === '') {
            return false;
        }

        foreach (self::BOT_USER_AGENT_FRAGMENTS as $bot) {
            if (str_contains($ua, $bot)) {
                return true;
            }
        }

        return false;
    }

    private function normalizeFile(string $file): string
    {
        $base = rtrim(str_replace('\\', '/', base_path()), '/').'/';
        $normalized = str_replace('\\', '/', $file);

        return str_starts_with($normalized, $base)
            ? substr($normalized, strlen($base))
            : $normalized;
    }

    private function buildTraceExcerpt(Throwable $e): string
    {
        $lines = explode("\n", $e->getTraceAsString());
        $base = str_replace('\\', '/', base_path());
        $trimmed = array_map(
            static fn (string $line) => str_replace([$base.'/', $base.'\\'], '', str_replace('\\', '/', $line)),
            array_slice($lines, 0, 12)
        );

        return mb_substr(implode("\n", $trimmed), 0, 2500);
    }

    private function detectDevice(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'cli';
        }

        $lower = strtolower($userAgent);
        if (str_contains($lower, 'tablet') || str_contains($lower, 'ipad')) {
            return 'tablet';
        }
        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function pruneIfNeeded(): void
    {
        // Har 20 ta yaratilishda bir marta eski yozuvlarni yengil tozalash
        if (random_int(1, 20) !== 1) {
            return;
        }

        SystemErrorLog::query()
            ->where('is_resolved', true)
            ->where('resolved_at', '<', now()->subDays(30))
            ->delete();
    }
}
