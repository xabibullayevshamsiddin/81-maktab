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

        $headers = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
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
