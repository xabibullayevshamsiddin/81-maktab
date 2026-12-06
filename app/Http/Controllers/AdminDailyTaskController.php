<?php

namespace App\Http\Controllers;

use App\Models\DailyTask;
use App\Models\DailyTaskProgress;
use App\Models\DailyTaskUserStat;
use App\Models\DavraGame;
use App\Models\Exam;
use App\Models\Guide;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminDailyTaskController extends Controller
{
    public function index(Request $request)
    {
        $schemaReady = DailyTask::schemaReady();
        $q = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $summary = [
            'active_tasks' => 0,
            'today_completed' => 0,
            'total_stars' => 0,
            'active_users' => 0,
        ];
        $tasks = collect();
        $recentCompletions = collect();

        if ($schemaReady) {
            $todayStr = Carbon::now('Asia/Tashkent')->toDateString();

            $summary = [
                'active_tasks' => DailyTask::query()->where('is_active', true)->count(),
                'today_completed' => DailyTaskProgress::query()
                    ->whereDate('task_date', $todayStr)
                    ->whereIn('status', [DailyTaskProgress::STATUS_COMPLETED, DailyTaskProgress::STATUS_CLAIMED])
                    ->count(),
                'total_stars' => (int) DailyTaskUserStat::query()->sum('total_stars'),
                'active_users' => DailyTaskUserStat::query()->where('tasks_completed_count', '>', 0)->count(),
            ];

            $query = DailyTask::query()
                ->with('creator:id,name')
                ->withCount([
                    'progresses as completed_count' => fn ($q) => $q->whereIn('status', [DailyTaskProgress::STATUS_COMPLETED, DailyTaskProgress::STATUS_CLAIMED]),
                    'progresses as today_completed_count' => fn ($q) => $q->whereDate('task_date', $todayStr)->whereIn('status', [DailyTaskProgress::STATUS_COMPLETED, DailyTaskProgress::STATUS_CLAIMED]),
                ])
                ->orderBy('sort_order')
                ->latest('id');

            if ($q !== '') {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', '%'.$q.'%')
                        ->orWhere('description', 'like', '%'.$q.'%')
                        ->orWhere('reward_prize', 'like', '%'.$q.'%');
                });
            }

            if ($category !== '' && array_key_exists($category, DailyTask::CATEGORIES)) {
                $query->where('category', $category);
            }

            $tasks = $query->paginate(15)->withQueryString();

            $recentCompletions = DailyTaskProgress::query()
                ->whereIn('status', [DailyTaskProgress::STATUS_COMPLETED, DailyTaskProgress::STATUS_CLAIMED])
                ->with(['user:id,name,grade', 'task:id,title,reward_points,reward_prize'])
                ->latest('completed_at')
                ->limit(15)
                ->get();
        }

        return view('admin.daily-tasks.index', [
            'schemaReady' => $schemaReady,
            'summary' => $summary,
            'tasks' => $tasks,
            'recentCompletions' => $recentCompletions,
            'categories' => DailyTask::CATEGORIES,
            'filters' => ['q' => $q, 'category' => $category],
        ]);
    }

    public function create()
    {
        return view('admin.daily-tasks.form', array_merge(
            ['task' => new DailyTask([
                'category' => 'homework',
                'task_type' => DailyTask::TYPE_PLAY_GAME,
                'schedule_type' => DailyTask::SCHEDULE_DAILY,
                'target_count' => 1,
                'target_unit' => 'qism',
                'reward_points' => 20,
                'is_active' => true,
                'sort_order' => 0,
            ])],
            $this->formLookups()
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTask($request);
        $data['created_by'] = $request->user()?->id;

        DailyTask::query()->create($data);

        return redirect()
            ->route('admin.daily-tasks.index')
            ->with('success', 'Kunlik vazifa muvaffaqiyatli qo‘shildi.');
    }

    public function edit(DailyTask $dailyTask)
    {
        return view('admin.daily-tasks.form', array_merge(
            ['task' => $dailyTask],
            $this->formLookups()
        ));
    }

    public function update(Request $request, DailyTask $dailyTask): RedirectResponse
    {
        $data = $this->validateTask($request);
        $dailyTask->update($data);

        return redirect()
            ->route('admin.daily-tasks.index')
            ->with('success', 'Kunlik vazifa yangilandi.');
    }

    public function toggle(DailyTask $dailyTask): RedirectResponse
    {
        $dailyTask->update(['is_active' => ! $dailyTask->is_active]);

        return back()->with('success', $dailyTask->is_active ? 'Vazifa faollashtirildi.' : 'Vazifa vaqtincha to‘xtatildi.');
    }

    public function destroy(DailyTask $dailyTask): RedirectResponse
    {
        $dailyTask->delete();

        return redirect()
            ->route('admin.daily-tasks.index')
            ->with('success', 'Kunlik vazifa o‘chirildi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formLookups(): array
    {
        $games = DavraGame::schemaReady()
            ? DavraGame::query()->where('status', DavraGame::STATUS_APPROVED)->orderBy('title')->get(['id', 'slug', 'title'])
            : collect();

        $exams = Exam::query()->where('is_active', true)->latest()->limit(60)->get(['id', 'title']);
        $guides = Guide::query()->where('is_published', true)->latest()->limit(60)->get(['id', 'slug', 'title']);

        return [
            'categories' => DailyTask::CATEGORIES,
            'taskTypes' => DailyTask::TASK_TYPES,
            'schedules' => DailyTask::SCHEDULES,
            'games' => $games,
            'exams' => $exams,
            'guides' => $guides,
            'grades' => school_grade_options(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTask(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', Rule::in(array_keys(DailyTask::CATEGORIES))],
            'task_type' => ['required', Rule::in(array_keys(DailyTask::TASK_TYPES))],
            'game_slug' => ['nullable', 'string', 'max:160'],
            'exam_id' => ['nullable', 'integer', 'exists:exams,id'],
            'guide_slug' => ['nullable', 'string', 'max:160'],
            'target_url' => ['nullable', 'url', 'max:500'],
            'target_count' => ['required', 'integer', 'min:1', 'max:500'],
            'target_unit' => ['required', 'string', 'max:32'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:360'],
            'reward_points' => ['required', 'integer', 'min:1', 'max:10000'],
            'reward_prize' => ['nullable', 'string', 'max:255'],
            'schedule_type' => ['required', Rule::in(array_keys(DailyTask::SCHEDULES))],
            'task_date' => ['nullable', 'required_if:schedule_type,single_date', 'date'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'weekdays_json' => ['nullable', 'array'],
            'weekdays_json.*' => ['integer', 'min:1', 'max:7'],
            'allowed_grades' => ['nullable', 'array'],
            'allowed_grades.*' => ['string', 'max:20'],
            'icon' => ['nullable', 'string', 'max:64'],
            'accent_color' => ['nullable', 'string', 'max:24'],
            'requires_proof' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $catMeta = DailyTask::CATEGORIES[$validated['category']];
        $taskType = $validated['task_type'];

        $targetType = null;
        $targetId = null;
        $targetSlug = null;

        if ($taskType === DailyTask::TYPE_PLAY_GAME && filled($validated['game_slug'] ?? null)) {
            $targetType = 'game';
            $targetSlug = trim((string) $validated['game_slug']);
        } elseif ($taskType === DailyTask::TYPE_TAKE_EXAM && ! empty($validated['exam_id'])) {
            $targetType = 'exam';
            $targetId = (int) $validated['exam_id'];
        } elseif ($taskType === DailyTask::TYPE_WATCH_GUIDE && filled($validated['guide_slug'] ?? null)) {
            $targetType = 'guide';
            $targetSlug = trim((string) $validated['guide_slug']);
        }

        $allowedGrades = array_values(array_filter((array) ($validated['allowed_grades'] ?? [])));
        $weekdays = array_values(array_unique(array_map('intval', (array) ($validated['weekdays_json'] ?? []))));

        return [
            'title' => trim($validated['title']),
            'description' => isset($validated['description']) && trim($validated['description']) !== '' ? trim($validated['description']) : null,
            'category' => $validated['category'],
            'task_type' => $taskType,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'target_slug' => $targetSlug,
            'target_url' => isset($validated['target_url']) && trim($validated['target_url']) !== '' ? trim($validated['target_url']) : null,
            'target_count' => (int) $validated['target_count'],
            'target_unit' => trim($validated['target_unit']),
            'duration_minutes' => ! empty($validated['duration_minutes']) ? (int) $validated['duration_minutes'] : null,
            'reward_points' => (int) $validated['reward_points'],
            'reward_prize' => isset($validated['reward_prize']) && trim($validated['reward_prize']) !== '' ? trim($validated['reward_prize']) : null,
            'schedule_type' => $validated['schedule_type'],
            'task_date' => $validated['schedule_type'] === DailyTask::SCHEDULE_SINGLE_DATE ? ($validated['task_date'] ?? null) : null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'weekdays_json' => $validated['schedule_type'] === DailyTask::SCHEDULE_WEEKDAYS ? $weekdays : null,
            'allowed_grades' => $allowedGrades !== [] ? $allowedGrades : null,
            'icon' => filled($validated['icon'] ?? null) ? trim((string) $validated['icon']) : $catMeta['icon'],
            'accent_color' => filled($validated['accent_color'] ?? null) ? trim((string) $validated['accent_color']) : $catMeta['color'],
            'requires_proof' => $request->boolean('requires_proof'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
