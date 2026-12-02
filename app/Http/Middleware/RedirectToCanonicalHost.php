<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Production'da eski/qo'shimcha domenlardan (masalan, 81-school.elitemc.uz, www.81-school.uz)
 * rasmiy APP_URL domeniga (https://81-school.uz) 301 yo'naltirish.
 */
class RedirectToCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment(['local', 'testing'])) {
            return $next($request);
        }

        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        if ($request->is('telegram/webhook/*', 'cron/*', 'health')) {
            return $next($request);
        }

        $canonicalUrl = rtrim(trim((string) config('app.url', '')), '/');
        if ($canonicalUrl === '' || ! str_starts_with(strtolower($canonicalUrl), 'https://')) {
            return $next($request);
        }

        $canonicalHost = strtolower((string) parse_url($canonicalUrl, PHP_URL_HOST));
        $incomingHost = strtolower((string) $request->getHost());

        if ($canonicalHost === '' || $incomingHost === '' || $incomingHost === $canonicalHost) {
            return $next($request);
        }

        $isLegacyOrWww = $incomingHost === 'www.'.$canonicalHost
            || str_ends_with($incomingHost, '.elitemc.uz');

        if (! $isLegacyOrWww) {
            return $next($request);
        }

        $target = $canonicalUrl.$request->getRequestUri();

        return redirect()->away($target, 301);
    }
}
