<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ExpireDonationMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = $request->user();
            if ($user && $user->donation_rank !== null && $user->isDonationExpired()) {
                $user->expireDonationIfPast();
            }

            if (Cache::add('donations_lazy_expire_lock', 1, 60)) {
                User::query()
                    ->whereNotNull('donation_rank')
                    ->whereNotNull('donation_rank_expires_at')
                    ->where('donation_rank_expires_at', '<=', now())
                    ->limit(25)
                    ->get()
                    ->each(fn (User $expiredUser) => $expiredUser->expireDonationIfPast());
            }
        } catch (\Throwable) {
            // Never block incoming web requests on donor expiry sweep
        }

        return $next($request);
    }
}
