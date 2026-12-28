<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * /index.php va /index.php/... duplikat URL'larni toza canonical URL'ga 301 yo'naltiradi.
 */
class RedirectIndexPhp
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $rawUri = (string) $request->server('REQUEST_URI', '');
        if ($rawUri === '/index.php' || str_starts_with($rawUri, '/index.php/') || str_starts_with($rawUri, '/index.php?')) {
            $cleanPath = preg_replace('#^/index\.php#', '', $rawUri) ?? '/';
            if ($cleanPath === '' || $cleanPath[0] === '?') {
                $cleanPath = '/'.$cleanPath;
            }

            return redirect()->to($request->getSchemeAndHttpHost().$cleanPath, 301);
        }

        return $next($request);
    }
}
