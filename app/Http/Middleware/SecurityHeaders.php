<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Brauzer darajasidagi asosiy himoya sarlavhalari.
 * - X-Frame-Options: sayt (ayniqsa admin panel) boshqa saytlar iframe'iga joylanmasin (clickjacking).
 * - X-Content-Type-Options: brauzer fayl turini "taxmin" qilmasin.
 * - Referrer-Policy: boshqa saytlarga to'liq URL (tokenlar bilan) yuborilmasin.
 * - HSTS: faqat HTTPS so'rovlarda — brauzer saytni keyin faqat HTTPS orqali ochadi.
 * Javobda sarlavha allaqachon bo'lsa, u o'zgartirilmaydi.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $csp = implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self' https://davrabooks.uz",
            "script-src 'self' 'unsafe-inline' https://challenges.cloudflare.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://unpkg.com https://static.cloudflareinsights.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
            "img-src 'self' data: blob: https:",
            "media-src 'self' data: blob: https:",
            "connect-src 'self' https://challenges.cloudflare.com https://davrabooks.uz https://cloudflareinsights.com",
            "frame-src 'self' https://davrabooks.uz https://challenges.cloudflare.com https://www.youtube.com https://www.youtube-nocookie.com https://t.me https://www.instagram.com https://www.tiktok.com",
        ]);

        $headers = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), geolocation=(), payment=(), usb=(), microphone=(self)',
            'Content-Security-Policy' => $csp,
        ];

        if ($request->isSecure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000';
        }

        foreach ($headers as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        return $response;
    }
}
