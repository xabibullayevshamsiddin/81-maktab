<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Saytda manzildagi hech bir parametr massiv emas. Botlar yuboradigan `?q[]=x` kabi so'rovlar
 * matn kutgan sahifalarda 500 xato berardi — bunday qiymatlar e'tiborsiz qoldiriladi.
 */
class DropArrayQueryValues
{
    public function handle(Request $request, Closure $next): Response
    {
        $query = $request->query->all();
        $clean = array_filter($query, fn ($value) => ! is_array($value));

        if (count($clean) !== count($query)) {
            $request->query->replace($clean);
        }

        return $next($request);
    }
}
