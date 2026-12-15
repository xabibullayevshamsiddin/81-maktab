<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentGradeSelectionIsResolved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !method_exists($user, 'needsGradeSelection') || !$user->needsGradeSelection()) {
            return $next($request);
        }

        if (
            $request->routeIs([
                'onboarding.show',
                'onboarding.store',
                'profile.grade-selection.show',
                'profile.grade-selection.update',
                'profile.show',
                'logout',
                'locale.switch',
            ])
        ) {
            return $next($request);
        }

        $isInitialOnboarding = blank($user->grade) && blank($user->grade_selection_reason);
        $targetRoute = $isInitialOnboarding ? 'onboarding.show' : 'profile.show';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $isInitialOnboarding
                    ? 'Davom etish uchun sinfingizni yoki ota-ona ekanligingizni tanlang.'
                    : 'Davom etish uchun sinfingizni qayta tanlang.',
                'redirect' => route($targetRoute),
            ], 409);
        }

        if ($isInitialOnboarding) {
            return redirect()->route('onboarding.show');
        }

        return redirect()
            ->route('profile.show')
            ->with('error', $user->grade_selection_reason ?: 'Davom etish uchun sinfingizni qayta tanlang.')
            ->with('toast_type', 'warning');
    }
}
