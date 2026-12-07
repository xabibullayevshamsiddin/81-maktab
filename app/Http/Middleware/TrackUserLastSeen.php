<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tizimga kirgan foydalanuvchining oxirgi faollik vaqtini (last_seen_at)
 * bazaga ortiqcha yuk tushirmasdan (45 soniyada bir marta) yangilab boradi.
 */
class TrackUserLastSeen
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User && User::lastSeenSchemaReady()) {
            $now = now();
            $lastSeen = $user->last_seen_at;

            if ($lastSeen === null || $lastSeen->lte($now->copy()->subSeconds(45))) {
                try {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['last_seen_at' => $now]);

                    $user->setAttribute('last_seen_at', $now);
                } catch (\Throwable) {
                    // Kuzatuv hech qachon asosiy so'rovni buzmasin
                }
            }
        }

        return $next($request);
    }
}
