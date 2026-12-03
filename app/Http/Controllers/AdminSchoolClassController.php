<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromoteAcademicYearRequest;
use App\Http\Requests\StoreSchoolClassRequest;
use App\Http\Requests\UpdateSchoolClassCapacityRequest;
use App\Models\AcademicYearPromotion;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\SchoolClassLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use LogicException;

class AdminSchoolClassController extends Controller
{
    public function __construct(
        private readonly SchoolClassLifecycleService $schoolClassLifecycleService,
    ) {
    }

    public function index(): View
    {
        $studentCounts = User::query()
            ->selectRaw('grade, COUNT(*) as aggregate')
            ->whereNotNull('grade')
            ->where('grade', '!=', '')
            ->where('is_parent', false)
            ->whereHas('roleRelation', fn ($query) => $query->where('name', User::ROLE_USER))
            ->groupBy('grade')
            ->pluck('aggregate', 'grade')
            ->map(fn ($count) => (int) $count)
            ->all();

        $all = SchoolClass::query()
            ->orderBy('grade_number')
            ->orderBy('sort_order')
            ->orderBy('section')
            ->get()
            ->each(function (SchoolClass $schoolClass) use ($studentCounts): void {
                $count = $studentCounts[$schoolClass->display_name] ?? 0;
                $limit = $schoolClass->max_students;

                $schoolClass->setAttribute('student_count', $count);
                $schoolClass->setAttribute('fill_percent', $limit ? min(100, (int) round($count * 100 / $limit)) : null);
                $schoolClass->setAttribute('is_full', $limit !== null && $limit > 0 && $count >= $limit);
            });

        [$active, $inactive] = $all->partition(fn (SchoolClass $schoolClass) => (bool) $schoolClass->is_active);

        // Har bir sinf raqami (1–11) uchun qator; sinfi bo'lmagan raqamlar ham ko'rinadi.
        $grades = collect(range(1, 11))
            ->mapWithKeys(fn (int $grade) => [$grade => $active->where('grade_number', $grade)->values()]);

        $stats = [
            'active_classes' => $active->count(),
            'students' => (int) $active->sum('student_count'),
            'full_classes' => $active->where('is_full', true)->count(),
            'empty_classes' => $active->where('student_count', 0)->count(),
            'needs_selection' => User::query()
                ->where('grade_needs_selection', true)
                ->where('is_parent', false)
                ->whereHas('roleRelation', fn ($query) => $query->where('name', User::ROLE_USER))
                ->count(),
        ];

        $latestPromotion = AcademicYearPromotion::query()
            ->latest('executed_at')
            ->first();

        return view('admin.school-classes.index', [
            'grades' => $grades,
            'inactiveClasses' => $inactive->values(),
            'stats' => $stats,
            'latestPromotion' => $latestPromotion,
            'autoPromotion' => $this->autoPromotionInfo(),
        ]);
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $result = $this->schoolClassLifecycleService->upsertClass(
                (int) $validated['grade_number'],
                (string) $validated['section'],
                isset($validated['max_students']) ? (int) $validated['max_students'] : null,
            );
        } catch (LogicException $exception) {
            return $this->back('error', $exception->getMessage(), 'warning');
        }

        $name = $result['class']->display_name;

        return match (true) {
            $result['created'] => $this->back('success', "{$name} sinfi qo'shildi."),
            $result['reactivated'] => $this->back('success', "{$name} sinfi qayta faollashtirildi."),
            default => $this->back('success', "{$name} sinfi allaqachon faol.", 'info'),
        };
    }

    public function activate(SchoolClass $schoolClass): RedirectResponse
    {
        if ($schoolClass->is_active) {
            return $this->back('success', "{$schoolClass->display_name} sinfi allaqachon faol.", 'info');
        }

        $this->schoolClassLifecycleService->upsertClass(
            (int) $schoolClass->grade_number,
            (string) $schoolClass->section,
        );

        return $this->back('success', "{$schoolClass->display_name} sinfi qayta faollashtirildi.");
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        if (! $schoolClass->is_active) {
            return $this->back('error', "{$schoolClass->display_name} sinfi allaqachon faol emas.", 'warning');
        }

        $summary = $this->schoolClassLifecycleService->disbandClass($schoolClass, auth()->id());

        return $this->back(
            'success',
            "{$summary['class_name']} sinfi o'chirildi. {$summary['affected_users']} ta o'quvchi qayta sinf tanlashga yuborildi.",
            'warning',
        );
    }

    public function updateCapacity(UpdateSchoolClassCapacityRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $limit = $request->limit();

        $schoolClass->update(['max_students' => $limit]);
        forget_school_grade_cache();

        $limitText = $limit !== null ? "{$limit} ta" : 'cheksiz';

        return $this->back('success', "{$schoolClass->display_name} sinfi limiti: {$limitText}.");
    }

    public function promote(PromoteAcademicYearRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $summary = $this->schoolClassLifecycleService->promoteAcademicYear(
                fromYear: (int) $validated['from_year'],
                toYear: (int) $validated['to_year'],
                dryRun: (bool) ($validated['dry_run'] ?? false),
                force: (bool) ($validated['force'] ?? false),
                actorId: auth()->id(),
            );
        } catch (LogicException $exception) {
            return $this->back('error', $exception->getMessage(), 'warning');
        }

        $newFirstGrade = $summary['new_first_grade_classes'] > 0
            ? ", yangi 1-sinf: {$summary['new_first_grade_classes']} ta"
            : '';

        $message = "Ko'tarildi: {$summary['promoted_classes']} ta sinf ({$summary['promoted_students']} ta o'quvchi), "
            ."bitiruvchi: {$summary['graduated_classes']} ta sinf ({$summary['graduated_students']} ta o'quvchi){$newFirstGrade}.";

        return redirect()
            ->route('admin.school-classes.index')
            ->with('success', ($summary['dry_run'] ? 'Sinov (hech narsa o\'zgarmadi): ' : '').$message)
            ->with('toast_type', $summary['dry_run'] ? 'warning' : 'success')
            ->with('promotion_summary', $summary);
    }

    /** @return array{enabled: bool, next_date: string} */
    private function autoPromotionInfo(): array
    {
        $now = now('Asia/Tashkent');
        $year = max(SchoolClassLifecycleService::AUTO_PROMOTION_FIRST_YEAR, (int) $now->year);
        $done = AcademicYearPromotion::query()->where(['from_year' => $year, 'to_year' => $year + 1])->exists();
        if ($done || $now->greaterThan($now->copy()->setDate($year, 9, 1)->endOfDay())) {
            $year++;
        }

        return [
            'enabled' => $this->schoolClassLifecycleService->autoPromotionEnabled(),
            'next_date' => sprintf('01.09.%d', $year),
        ];
    }

    private function back(string $key, string $message, string $toast = 'success'): RedirectResponse
    {
        return redirect()
            ->route('admin.school-classes.index')
            ->with($key, $message)
            ->with('toast_type', $toast);
    }
}
