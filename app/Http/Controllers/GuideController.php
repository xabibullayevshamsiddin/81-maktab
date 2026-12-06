<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use App\Models\GuideCategory;
use App\Models\GuideFeedback;
use App\Models\GuideProgress;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuideController extends Controller
{
    private const VIEWED_SESSION_KEY = 'guides_viewed';

    private const VOTER_SESSION_KEY = 'guides_voter_token';

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $audience = (string) $request->query('for', '');
        $audience = in_array($audience, Guide::AUDIENCES, true) ? $audience : '';

        $user = $request->user();
        $userAudience = Guide::audienceForUser($user);

        $all = Guide::publishedInOrder();

        $filtered = $all
            ->filter(fn (Guide $g) => $audience === '' || $g->isForAudience($audience))
            ->filter(fn (Guide $g) => $q === '' || $this->matchesQuery($g, $q))
            ->values();

        $groups = $filtered
            ->groupBy(fn (Guide $g) => (string) ($g->guide_category_id ?? 0))
            ->map(fn (Collection $items) => [
                'category' => $items->first()->category,
                'guides' => $items->values(),
            ])
            ->values();

        $watchedIds = $this->watchedIds($user);

        // Foydalanuvchi o'z roli uchun mo'ljallangan qo'llanmalar bo'yicha progressi
        // Xodimlar (admin, muharrir) barcha qo'llanmalarni bilishi kerak.
        $relevant = $userAudience === Guide::AUDIENCE_STAFF
            ? $all
            : $all->filter(fn (Guide $g) => $g->isForAudience($userAudience))->values();
        $progress = null;
        if ($user && $relevant->isNotEmpty()) {
            $done = $relevant->filter(fn (Guide $g) => in_array($g->id, $watchedIds, true))->count();
            $progress = [
                'done' => $done,
                'total' => $relevant->count(),
                'percent' => (int) round($done * 100 / $relevant->count()),
                'next' => $relevant->first(fn (Guide $g) => ! in_array($g->id, $watchedIds, true)),
            ];
        }

        $categories = GuideCategory::query()
            ->ordered()
            ->whereIn('id', $filtered->pluck('guide_category_id')->filter()->unique())
            ->get();

        return view('guides.index', [
            'groups' => $groups,
            'categories' => $categories,
            'total' => $all->count(),
            'found' => $filtered->count(),
            'q' => $q,
            'audience' => $audience,
            'userAudience' => $userAudience,
            'watchedIds' => $watchedIds,
            'progress' => $progress,
        ]);
    }

    public function show(Request $request, Guide $guide): View
    {
        $user = $request->user();
        $canPreview = $user instanceof User && $user->canManageContent();

        abort_unless($guide->is_published || $canPreview, 404);

        if ($guide->is_published) {
            $viewed = (array) $request->session()->get(self::VIEWED_SESSION_KEY, []);
            if (! in_array($guide->id, $viewed, true)) {
                $guide->increment('views');
                $viewed[] = $guide->id;
                $request->session()->put(self::VIEWED_SESSION_KEY, array_slice($viewed, -200));
            }
        }

        if ($guide->is_published && $user instanceof User) {
            app(\App\Services\DailyTaskService::class)->recordAutoProgress(
                $user,
                \App\Models\DailyTask::TYPE_WATCH_GUIDE,
                (int) $guide->id,
                (string) $guide->slug
            );
        }

        $guide->loadMissing('category');

        $ordered = Guide::publishedInOrder();
        $position = $ordered->search(fn (Guide $g) => $g->id === $guide->id);
        $prev = $position !== false && $position > 0 ? $ordered->get($position - 1) : null;
        $next = $position !== false ? $ordered->get($position + 1) : null;

        $related = $ordered
            ->filter(fn (Guide $g) => $g->id !== $guide->id
                && $g->guide_category_id === $guide->guide_category_id
                && $g->id !== $prev?->id
                && $g->id !== $next?->id)
            ->take(4)
            ->values();

        $watchedIds = $this->watchedIds($user);
        $vote = GuideFeedback::query()
            ->where('guide_id', $guide->id)
            ->where('voter_key', $this->voterKey($request, false))
            ->value('helpful');

        return view('guides.show', [
            'guide' => $guide,
            'prev' => $prev,
            'next' => $next,
            'related' => $related,
            'position' => $position === false ? null : $position + 1,
            'totalCount' => $ordered->count(),
            'isWatched' => in_array($guide->id, $watchedIds, true),
            'watchedIds' => $watchedIds,
            'vote' => $vote === null ? null : (bool) $vote,
        ]);
    }

    public function toggleWatched(Request $request, Guide $guide): JsonResponse|RedirectResponse
    {
        abort_unless($guide->is_published, 404);

        $user = $request->user();
        $progress = GuideProgress::query()->firstOrNew([
            'guide_id' => $guide->id,
            'user_id' => $user->id,
        ]);

        $watched = $request->has('watched')
            ? $request->boolean('watched')
            : $progress->completed_at === null;

        // Video tugaganda avtomatik belgi qo'yiladi, lekin hech qachon avtomatik olib tashlanmaydi.
        if ($request->boolean('auto') && ! $watched) {
            $watched = $progress->completed_at !== null;
        }

        $progress->completed_at = $watched ? ($progress->completed_at ?? now()) : null;
        $progress->save();

        if ($request->expectsJson()) {
            return response()->json([
                'watched' => $watched,
                'message' => $watched ? __('public.guides.marked_watched') : __('public.guides.unmarked_watched'),
            ]);
        }

        return back()
            ->with('success', $watched ? __('public.guides.marked_watched') : __('public.guides.unmarked_watched'))
            ->with('toast_type', 'success');
    }

    public function feedback(Request $request, Guide $guide): JsonResponse|RedirectResponse
    {
        abort_unless($guide->is_published, 404);

        $data = $request->validate([
            'helpful' => ['required', 'boolean'],
        ]);

        $helpful = (bool) $data['helpful'];
        $voterKey = $this->voterKey($request, true);

        DB::transaction(function () use ($guide, $helpful, $voterKey, $request): void {
            $existing = GuideFeedback::query()
                ->where('guide_id', $guide->id)
                ->where('voter_key', $voterKey)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->helpful === $helpful) {
                return;
            }

            if ($existing) {
                $existing->update(['helpful' => $helpful]);
                $guide->decrement($helpful ? 'helpful_no' : 'helpful_yes');
            } else {
                GuideFeedback::create([
                    'guide_id' => $guide->id,
                    'user_id' => $request->user()?->id,
                    'voter_key' => $voterKey,
                    'helpful' => $helpful,
                ]);
            }

            $guide->increment($helpful ? 'helpful_yes' : 'helpful_no');
        });

        $guide->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'vote' => $helpful,
                'helpful_yes' => $guide->helpful_yes,
                'helpful_no' => $guide->helpful_no,
                'percent' => $guide->helpfulPercent(),
                'message' => __('public.guides.feedback_thanks'),
            ]);
        }

        return back()
            ->with('success', __('public.guides.feedback_thanks'))
            ->with('toast_type', 'success');
    }

    private function matchesQuery(Guide $guide, string $q): bool
    {
        $haystack = implode(' ', [
            $guide->title,
            $guide->summary,
            (string) $guide->body,
            $guide->category?->localizedName() ?? '',
            collect($guide->chapterList())->pluck('label')->implode(' '),
        ]);

        foreach (preg_split('/\s+/u', $q) ?: [] as $word) {
            if ($word !== '' && mb_stripos($haystack, $word) === false) {
                return false;
            }
        }

        return true;
    }

    /** @return array<int, int> */
    private function watchedIds(?User $user): array
    {
        if (! $user) {
            return [];
        }

        return GuideProgress::query()
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->pluck('guide_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function voterKey(Request $request, bool $create): string
    {
        if ($user = $request->user()) {
            return 'user:'.$user->id;
        }

        $token = (string) $request->session()->get(self::VOTER_SESSION_KEY, '');
        if ($token === '' && $create) {
            $token = Str::random(40);
            $request->session()->put(self::VOTER_SESSION_KEY, $token);
        }

        return 'guest:'.($token === '' ? '-' : sha1($token));
    }
}
