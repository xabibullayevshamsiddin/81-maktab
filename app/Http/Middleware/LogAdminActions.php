<?php

namespace App\Http\Middleware;

use App\Services\AdminAuditLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Xodimlar (super_admin, admin, editor, moderator) tomonidan bajarilgan barcha
 * o'zgartiruvchi (POST/PUT/PATCH/DELETE) boshqaruv harakatlarini avtomatik audit jurnaliga yozadi.
 */
class LogAdminActions
{
    private const MUTATING_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    private const TRACKED_ROUTE_PREFIXES = [
        'admin.',
        'user.',
        'posts.',
        'categories.',
        'calendar-events.',
        'teachers.',
        'profile.exams.',
    ];

    private const TRACKED_EXACT_ROUTES = [
        'feature-requests.status',
        'feature-requests.replies.store',
        'feature-requests.destroy',
        'chat.destroy',
        'chat.clear',
        'chat.block',
        'chat.user.deactivate',
        'chat.user.activate',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array(strtoupper($request->method()), self::MUTATING_METHODS, true)) {
            return $next($request);
        }

        $user = $request->user();
        if (! $user || ! $user->canAccessDashboard()) {
            return $next($request);
        }

        if (! $this->shouldTrack($request)) {
            return $next($request);
        }

        $logger = app(AdminAuditLogger::class);
        $before = [];

        try {
            $before = $logger->captureBeforeSnapshot($request);
        } catch (Throwable) {
            $before = [];
        }

        $response = $next($request);

        try {
            $logger->recordFromRequest($request, $response, $user, $before);
        } catch (Throwable) {
            // Audit log hech qachon asosiy so'rovni buzmasin
        }

        return $response;
    }

    private function shouldTrack(Request $request): bool
    {
        $routeName = (string) ($request->route()?->getName() ?? '');

        if ($routeName !== '') {
            if (in_array($routeName, self::TRACKED_EXACT_ROUTES, true)) {
                return true;
            }
            foreach (self::TRACKED_ROUTE_PREFIXES as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    return true;
                }
            }
        }

        // Nomsiz admin/* marshrutlar ham e'tibordan chetda qolmasin
        return $request->is('admin/*');
    }
}
