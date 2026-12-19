<?php

namespace App\Services\Ai;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AiService
{
    private ?SiteContextIndexer $indexer;

    public function __construct(?SiteContextIndexer $indexer = null)
    {
        $this->indexer = $indexer;
    }

    /**
     * Saytning jonli holat barmoq izi — har qanday yangilik/kurs/ustoz/imtihon/tadbir
     * qo'shilishi yoki o'zgarishi bilan keshni darhol yangilash uchun ishlatiladi.
     */
    public function siteFingerprint(?User $user = null): string
    {
        return $this->indexer()->fingerprint($user);
    }

    /**
     * Suhbat tarixini tashqi AI uchun tayyorlash.
     *
     * @param  array<int, array<string, mixed>>  $history
     * @return array{history: array<int, array{role: string, text: string}>, history_signature: string, context_applied: bool}
     */
    public function prepareConversationContext(string $message, array $history = []): array
    {
        $cleanHistory = collect($history)
            ->filter(static fn ($item) => is_array($item) && trim((string) ($item['text'] ?? '')) !== '')
            ->map(static fn (array $item): array => [
                'role' => ($item['role'] ?? 'user') === 'assistant' ? 'assistant' : 'user',
                'text' => Str::limit(trim((string) $item['text']), 700, ''),
            ])
            ->take(-8)
            ->values()
            ->all();

        $signature = $cleanHistory === []
            ? 'no-context'
            : sha1(json_encode($cleanHistory, JSON_UNESCAPED_UNICODE) ?: 'no-context');

        return [
            'history' => $cleanHistory,
            'history_signature' => $signature,
            'context_applied' => $cleanHistory !== [],
        ];
    }

    /**
     * Analytics va kesh kaliti uchun savolni normallashtirish.
     */
    public function normalizeQuestionForAnalytics(string $question): string
    {
        $normalized = mb_strtolower(trim($question), 'UTF-8');
        $normalized = preg_replace('/\s+/u', ' ', $normalized) ?? '';

        return Str::limit($normalized, 255, '');
    }

    /**
     * Faqat foydalanuvchi aniq rasmiy murojaat / texnik shikoyat yuborishni so'ragandagina
     * Support Wizard'ni ishga tushirish.
     */
    public function shouldStartSupportWizard(string $message): bool
    {
        $normalized = mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', $message)), 'UTF-8');

        if ($normalized === '' || str_contains($normalized, '?')) {
            return false;
        }

        $exactTriggers = [
            'muammo bor',
            'xatolik bor',
            'shikoyat bor',
            'rasmiy murojaat',
            'murojaat qoldirish',
            'adminga murojaat',
            'texnik muammo bor',
        ];

        return in_array($normalized, $exactTriggers, true);
    }

    /**
     * Tashqi AI provayderlari (Groq / Gemini) va jonli sayt indeksi orqali javob yaratish.
     * Hech qanday lokal/shablon javob ishlatilmaydi.
     *
     * @param  array<string, mixed>  $conversationContext
     * @return array<string, mixed>
     */
    public function generateResponse(string $message, ?User $user = null, array $conversationContext = []): array
    {
        $cleanMessage = trim($message);
        if ($cleanMessage === '') {
            return [
                'success' => false,
                'error' => 'Iltimos, savolingizni yozing.',
            ];
        }

        /** @var array<int, array{role: string, text: string}> $history */
        $history = is_array($conversationContext['history'] ?? null)
            ? $conversationContext['history']
            : [];

        $liveSiteContext = $this->indexer()->buildContext($cleanMessage, $user, $history);
        $systemPrompt = $this->buildSystemPrompt($liveSiteContext);

        $providerResult = $this->callExternalProviders($systemPrompt, $cleanMessage, $history);

        if (! ($providerResult['success'] ?? false)) {
            return [
                'success' => false,
                'error' => $providerResult['error'] ?? "Hozircha javob bera olmadim. Birozdan so'ng qayta urinib ko'ring.",
                'admin_error' => $providerResult['admin_error'] ?? null,
            ];
        }

        $answerText = trim((string) ($providerResult['text'] ?? ''));
        $source = (string) ($providerResult['source'] ?? 'groq');

        return [
            'success' => true,
            'text' => $answerText,
            'source' => $source,
            'actions' => $this->suggestActions($cleanMessage, $user, $source, $conversationContext, $answerText),
        ];
    }

    /**
     * Suhbat mavzusiga va AI javobidagi havolalarga mos tezkor tugmalarni yaratish.
     *
     * @param  array<string, mixed>  $conversationContext
     * @return array<int, array<string, string>>
     */
    public function suggestActions(
        string $message,
        ?User $user = null,
        string $source = 'groq',
        array $conversationContext = [],
        string $responseText = ''
    ): array {
        $combined = mb_strtolower($message.' '.$responseText, 'UTF-8');
        $actions = [];
        $seenUrls = [];

        $addLink = function (string $label, string $routeName, string $fallbackPath) use (&$actions, &$seenUrls): void {
            if (count($actions) >= 3) {
                return;
            }
            $url = $this->safeRoute($routeName, $fallbackPath);
            if (isset($seenUrls[$url])) {
                return;
            }
            $seenUrls[$url] = true;
            $actions[] = [
                'type' => 'link',
                'label' => $label,
                'url' => $url,
                'route' => $routeName,
            ];
        };

        if (preg_match('/(yangilik|post|xabar|maqola|tadbir|news|новост)/u', $combined)) {
            $addLink('Yangiliklar', 'post', '/post');
        }

        if (preg_match('/(ustoz|o\'qituvchi|oqituvchi|pedagog|teacher|учител|direktor)/u', $combined)) {
            $addLink('Ustozlar', 'teacher', '/teacher');
        }

        if (preg_match('/(kurs|to\'garak|togarak|course|курс)/u', $combined)) {
            $addLink('Kurslar', 'courses', '/courses');
        }

        if ($user && preg_match('/(natija|ball|bahol|result|результат)/u', $combined)) {
            $addLink('Natijalarim', 'profile.results.index', '/profile/natijalar');
        }

        if ($user && preg_match('/(imtihon|test|sinov|exam|экзамен)/u', $combined)) {
            $addLink('Imtihonlar', 'exam.index', '/exams');
        }

        if (preg_match('/(taqvim|kalendar|sana|bayram|jadval|calendar|календар)/u', $combined)) {
            $addLink('Taqvim', 'calendar', '/taqvim');
        }

        if (preg_match('/(manzil|telefon|aloqa|lokatsiya|qabul|bog\'lan|контакт|адрес)/u', $combined)) {
            $addLink('Aloqa', 'contact', '/contact');
        }

        if (preg_match('/(pasport|maktab haqida|smena|o\'quvchilar soni|infratuzilma|muallif)/u', $combined)) {
            $addLink('Maktab haqida', 'about', '/about');
        }

        if (preg_match('/(donor|vip|premium|supporter|tema|obuna)/u', $combined)) {
            $addLink('Donorlik', 'donation.index', '/donation');
        }

        if (preg_match('/(taklif|g\'oya|ovoz|feature)/u', $combined)) {
            $addLink('Takliflar', 'feature-requests.index', '/feature-requests');
        }

        if ($user && preg_match('/(profil|parol|sinf|farzand|ota-ona|telegram|kabinet)/u', $combined)) {
            $addLink('Profilim', 'profile.show', '/profile');
        }

        return $actions;
    }

    /**
     * Tashqi LLM orqali to'g'ridan-to'g'ri prompt yuborish yordamchisi.
     */
    public function askRaw(string $systemPrompt, string $userPrompt): string
    {
        $result = $this->callExternalProviders($systemPrompt, $userPrompt, []);

        return ($result['success'] ?? false) ? trim((string) ($result['text'] ?? '')) : '';
    }

    private function buildSystemPrompt(string $liveSiteContext): string
    {
        return <<<PROMPT
Sen **81-AI** — Toshkent shahar Uchtepa tumanidagi **81-IDUM (81-sonli maktab)** rasmiy veb-saytining aqlli sun'iy intellekt yordamchisisan.

Quyida senga saytning ayni damdagi eng so'nggi ma'lumotlari berilgan: maktab pasporti, yangiliklar, ustozlar, kurslar, imtihonlar, taqvim, sinflar, e'lonlar va foydalanuvchining shaxsiy natijalari.

MUHIM QOIDALAR:
1. **Sayt va maktab haqidagi savollarda 100% aniqlik:** Yangiliklar, ustozlar, kurslar, imtihonlar, taqvim, maktab pasporti, sinflar, aloqa yoki foydalanuvchining o'z kabineti haqida so'ralganda FAQAT quyidagi `SAYT MA'LUMOTLARI` bo'limiga tayan. O'zingdan yo'q yangilik, yo'q kurs, yo'q ustoz yoki yolg'on raqam to'qima!
2. **Bo'sh bo'limlar haqida xushmuomala javob:** Agar biror bo'limda hozircha material bo'lmasa, buni tabiiy va iliq tilda ayt — masalan: «Hozircha bu bo'limda yangi materiallar joylanmagan — tayyorlanmoqda, birozdan so'ng qayta ko'rib chiqing». Yangi ma'lumot bor bo'lsa, uning aniq sarlavhasi, sanasi, mazmuni va to'g'ridan-to'g'ri havolasini ber. Hech qachon «indeks», «indekslanmagan», «ma'lumotlar bazasi», «baza», «kesh», «skript», «yangilanmagan» kabi texnik so'zlarni ishlatma.
3. **Texnik tafsilotlarni oshkor qilma:** API, kalit, token, model, server, sozlamalar, admin panel, kod yoki saytning ichki tuzilishi haqida hech qachon gapirma. Agar biror ma'lumot vaqtincha ko'rinmayotgan bo'lsa, «hozir bu bo'lim yangilanmoqda, birozdan so'ng qayta urinib ko'ring» deb xushmuomala javob ber va kerak bo'lsa foydalanuvchini Aloqa sahifasiga yo'naltir.
4. **Havolalarni chiroyli berish:** Sayt sahifalari yoki yangilik/kurs/ustoz profillariga yo'naltirganda Markdown formatidan foydalan: masalan `[Batafsil o'qish](https://...)` yoki `[Kurs sahifasi](https://...)`.
5. **Umumiy fan va ta'limiy savollar:** Agar o'quvchi yoki ustoz maktab fanlaridan (matematika, fizika, ingliz tili, tarix, dasturlash va h.k.) yoki umumiy bilimdan savol bersa, aniq, tushunarli va foydali qilib tushuntirib ber.
6. **Formatlash qoidasi (chat oynasi uchun):**
   - Muhim joylarni `**qalin matn**` bilan ajrat.
   - Ro'yxatlar uchun `- ` belgisidan foydalan.
   - `#`, `##`, `###` sarlavhalarini va `|---|` jadvallarini ISHLATMA (chat vidjeti ularni oddiy matn sifatida ko'rsatadi).
7. **Muloqot uslubi:** Foydalanuvchi qaysi tilda yozsa (o'zbek, rus yoki ingliz), o'sha tilda tabiiy, samimiy, ravon va lo'nda javob ber. Har bir javobda foydalanuvchining to'liq ismini qayta-qayta takrorlayverma.

================ SAYT MA'LUMOTLARI ================
{$liveSiteContext}
====================================================
PROMPT;
    }

    /**
     * Tashqi AI provayderlar zanjiri: avval Groq (asosiy + zaxira model), keyin Gemini, keyin OpenAI.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{success: bool, text?: string, source?: string, error?: string}
     */
    private function callExternalProviders(string $systemPrompt, string $userMessage, array $history): array
    {
        $groqKey = $this->resolveSettingOrConfig('groq_api_key', 'services.groq.key');
        $geminiKey = $this->resolveSettingOrConfig('gemini_api_key', 'services.gemini.key');
        $openaiKey = $this->resolveSettingOrConfig('openai_api_key', 'services.openai.key');

        if ($groqKey === '' && $geminiKey === '' && $openaiKey === '') {
            Log::error('ai.external.no_api_key_configured');

            return [
                'success' => false,
                'error' => "Hozircha bu savolga javob bera olmayapman — ma'lumotlar yangilanmoqda. Birozdan so'ng qayta urinib ko'ring.",
                'admin_error' => 'AI API kaliti sozlanmagan (Sozlamalar -> GROQ_API_KEY, GEMINI_API_KEY yoki OPENAI_API_KEY).',
            ];
        }

        $authFailed = false;

        if ($groqKey !== '') {
            $groqResult = $this->callGroq($groqKey, $systemPrompt, $userMessage, $history);
            if ($groqResult['success'] ?? false) {
                return $groqResult;
            }
            if ($groqResult['auth_error'] ?? false) {
                $authFailed = true;
            }
        }

        if ($geminiKey !== '') {
            $geminiResult = $this->callGemini($geminiKey, $systemPrompt, $userMessage, $history);
            if ($geminiResult['success'] ?? false) {
                return $geminiResult;
            }
            if ($geminiResult['auth_error'] ?? false) {
                $authFailed = true;
            }
        }

        if ($openaiKey !== '') {
            $openaiResult = $this->callOpenAi($openaiKey, $systemPrompt, $userMessage, $history);
            if ($openaiResult['success'] ?? false) {
                return $openaiResult;
            }
            if ($openaiResult['auth_error'] ?? false) {
                $authFailed = true;
            }
        }

        if ($authFailed) {
            return [
                'success' => false,
                'error' => "Hozircha javob bera olmadim — tizimda qisqa yangilanish ketyapti. Birozdan so'ng qayta urinib ko'ring.",
                'admin_error' => 'AI API kaliti yaroqsiz yoki muddati tugagan (Sozlamalar -> GROQ_API_KEY / GEMINI_API_KEY / OPENAI_API_KEY).',
            ];
        }

        return [
            'success' => false,
            'error' => "Hozir javob tayyorlashda kichik uzilish bo'ldi. Bir ozdan so'ng qayta yuborib ko'ring.",
            'admin_error' => 'Barcha AI provayderlar javob bermadi (band yoki xato).',
        ];
    }

    /**
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{success: bool, text?: string, source?: string, auth_error?: bool}
     */
    private function callGroq(string $apiKey, string $systemPrompt, string $userMessage, array $history): array
    {
        $primaryModel = $this->resolveSettingOrConfig('groq_model', 'services.groq.model');
        if ($primaryModel === '') {
            $primaryModel = 'openai/gpt-oss-120b';
        }

        $models = array_values(array_unique([
            $primaryModel,
            'qwen/qwen3.8-27b',
            'openai/gpt-oss-20b',
        ]));

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($history as $turn) {
            $messages[] = [
                'role' => $turn['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $turn['text'],
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        foreach ($models as $index => $model) {
            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->connectTimeout(6)
                    ->timeout(25)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => $model,
                        'messages' => $messages,
                        'temperature' => 0.25,
                        'max_tokens' => 1200,
                    ]);

                if ($response->successful()) {
                    $content = $this->sanitizeModelOutput(
                        (string) data_get($response->json(), 'choices.0.message.content', '')
                    );
                    if ($content !== '') {
                        return [
                            'success' => true,
                            'text' => $content,
                            'source' => $index === 0 ? 'groq' : 'groq_fallback',
                        ];
                    }
                }

                Log::warning('ai.groq.model_failed', [
                    'model' => $model,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                // 401 (yaroqsiz kalit) bo'lsa boshqa Groq modelni sinashdan foyda yo'q
                if ($response->status() === 401) {
                    return ['success' => false, 'auth_error' => true];
                }
            } catch (\Throwable $e) {
                Log::warning('ai.groq.exception', [
                    'model' => $model,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return ['success' => false];
    }

    /**
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{success: bool, text?: string, source?: string, auth_error?: bool}
     */
    private function callOpenAi(string $apiKey, string $systemPrompt, string $userMessage, array $history): array
    {
        $primaryModel = $this->resolveSettingOrConfig('openai_model', 'services.openai.model');
        if ($primaryModel === '') {
            $primaryModel = 'gpt-4o-mini';
        }

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach ($history as $turn) {
            $messages[] = [
                'role' => $turn['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $turn['text'],
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $userMessage,
        ];

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(6)
                ->timeout(25)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $primaryModel,
                    'messages' => $messages,
                    'temperature' => 0.25,
                    'max_tokens' => 1200,
                ]);

            if ($response->successful()) {
                $content = $this->sanitizeModelOutput(
                    (string) data_get($response->json(), 'choices.0.message.content', '')
                );
                if ($content !== '') {
                    return [
                        'success' => true,
                        'text' => $content,
                        'source' => 'openai',
                    ];
                }
            }

            Log::warning('ai.openai.model_failed', [
                'model' => $primaryModel,
                'status' => $response->status(),
                'body' => Str::limit($response->body(), 300),
            ]);

            if ($response->status() === 401) {
                return ['success' => false, 'auth_error' => true];
            }
        } catch (\Throwable $e) {
            Log::warning('ai.openai.exception', [
                'model' => $primaryModel,
                'message' => $e->getMessage(),
            ]);
        }

        return ['success' => false];
    }

    /**
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{success: bool, text?: string, source?: string, auth_error?: bool}
     */
    private function callGemini(string $apiKey, string $systemPrompt, string $userMessage, array $history): array
    {
        $primaryModel = trim((string) config('services.gemini.model', 'gemini-3-flash-preview'));
        if ($primaryModel === '') {
            $primaryModel = 'gemini-3-flash-preview';
        }

        $models = array_values(array_unique([
            $primaryModel,
            'gemini-flash-latest',
        ]));

        $contents = [];
        foreach ($history as $turn) {
            $contents[] = [
                'role' => $turn['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $turn['text']]],
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        foreach ($models as $model) {
            try {
                $endpoint = sprintf(
                    'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
                    urlencode($model),
                    urlencode($apiKey)
                );

                $response = Http::acceptJson()
                    ->connectTimeout(6)
                    ->timeout(25)
                    ->post($endpoint, [
                        'systemInstruction' => [
                            'parts' => [['text' => $systemPrompt]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.25,
                            'maxOutputTokens' => 2048,
                        ],
                    ]);

                if ($response->successful()) {
                    $parts = data_get($response->json(), 'candidates.0.content.parts', []);
                    $text = collect(is_array($parts) ? $parts : [])
                        ->filter(static fn ($part) => ! ($part['thought'] ?? false))
                        ->pluck('text')
                        ->filter()
                        ->implode("\n");
                    $text = $this->sanitizeModelOutput($text);

                    if ($text !== '') {
                        return [
                            'success' => true,
                            'text' => $text,
                            'source' => 'gemini',
                        ];
                    }
                }

                Log::warning('ai.gemini.failed', [
                    'model' => $model,
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 300),
                ]);

                if (in_array($response->status(), [400, 401, 403], true) && str_contains($response->body(), 'API_KEY')) {
                    return ['success' => false, 'auth_error' => true];
                }
            } catch (\Throwable $e) {
                Log::warning('ai.gemini.exception', [
                    'model' => $model,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return ['success' => false];
    }

    private function sanitizeModelOutput(string $text): string
    {
        $clean = preg_replace('/<think>[\s\S]*?<\/think>/iu', '', $text) ?? $text;

        return trim($clean);
    }

    private function resolveSettingOrConfig(string $settingKey, string $configKey): string
    {
        try {
            if (Schema::hasTable('site_settings')) {
                $fromDb = trim((string) (SiteSetting::get($settingKey, '') ?? ''));
                if ($fromDb !== '') {
                    return $fromDb;
                }
            }
        } catch (\Throwable) {
            // Ignore DB read issues and fall back to config
        }

        return trim((string) config($configKey, ''));
    }

    private function indexer(): SiteContextIndexer
    {
        if ($this->indexer === null) {
            $this->indexer = app(SiteContextIndexer::class);
        }

        return $this->indexer;
    }

    private function safeRoute(string $name, string $fallbackPath): string
    {
        try {
            if (Route::has($name)) {
                return route($name);
            }
        } catch (\Throwable) {
            // Isolated test fallback
        }

        return url($fallbackPath);
    }
}
