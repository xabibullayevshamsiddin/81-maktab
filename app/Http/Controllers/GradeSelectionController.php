<?php

namespace App\Http\Controllers;

use App\Http\Requests\SelectStudentGradeRequest;
use App\Services\UserActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeSelectionController extends Controller
{
    public function showOnboarding(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->needsGradeSelection()) {
            return redirect()->route('home');
        }

        if (filled($user->grade_selection_reason)) {
            return redirect()
                ->route('profile.show')
                ->with('error', $user->grade_selection_reason)
                ->with('toast_type', 'warning');
        }

        return view('login.onboarding', [
            'user' => $user,
        ]);
    }

    public function storeOnboarding(SelectStudentGradeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $isParent = $request->boolean('is_parent');
        $validated = $request->validated();
        $grade = $isParent ? null : ($validated['grade'] ?? null);

        $user->forceFill([
            'is_parent' => $isParent,
            'grade' => $grade,
            'grade_needs_selection' => false,
            'grade_selection_reason' => null,
        ])->save();

        if (! $isParent && $grade) {
            UserActivityLogger::log(
                $user,
                \App\Models\UserActivity::TYPE_GRADE_CHANGED,
                'Onboarding: sinf tanlandi -> ' . $grade,
                ['old_grade' => null],
                ['new_grade' => $grade]
            );
        }

        $redirect = redirect()
            ->route('home')
            ->with('success', $isParent
                ? "Ota-ona sifatida ro'yxatdan o'tish yakunlandi! Xush kelibsiz!"
                : "Sinfingiz ({$grade}) saqlandi! Xush kelibsiz!")
            ->with('toast_type', 'success');

        if ($isParent) {
            $redirect->with('show_parent_welcome', true);
        }

        return $redirect;
    }

    public function show(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->needsGradeSelection()) {
            return redirect()->route('profile.show');
        }

        return redirect()
            ->route('profile.show')
            ->with('error', $user->grade_selection_reason ?: 'Davom etish uchun sinfingizni tanlang.')
            ->with('toast_type', 'warning');
    }

    public function update(SelectStudentGradeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $previousGrade = $user->grade;

        $user->forceFill([
            'grade' => $validated['grade'],
            'grade_needs_selection' => false,
            'grade_selection_reason' => null,
        ])->save();

        UserActivityLogger::log(
            $user,
            \App\Models\UserActivity::TYPE_GRADE_CHANGED,
            'Sinf o\'zgartirildi: ' . ($previousGrade ?? 'yo\'q') . ' -> ' . $validated['grade'],
            ['old_grade' => $previousGrade],
            ['new_grade' => $validated['grade']]
        );

        return redirect()
            ->intended(route('profile.show'))
            ->with('success', 'Sinfingiz saqlandi. Saytdan foydalanishni davom ettirishingiz mumkin.')
            ->with('toast_type', 'success');
    }
}
