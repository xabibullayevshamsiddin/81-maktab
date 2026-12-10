<?php

namespace App\Http\Controllers;

use App\Models\AiInteraction;
use App\Models\ChatMessage;
use App\Models\Comment;
use App\Models\DailySiteVisit;
use App\Models\DavraGame;
use App\Models\Exam;
use App\Models\Guide;
use App\Models\Post;
use App\Models\Result;
use App\Models\SystemErrorLog;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $errorLevel = (string) $request->query('level', 'all');
        $errorStatus = (string) $request->query('status', 'unresolved');
        $errorQuery = trim((string) $request->query('q', ''));
        $periodDays = in_array((int) $request->query('days', 14), [7, 14, 30], true)
            ? (int) $request->query('days', 14)
            : 14;

        $errorSchemaReady = SystemErrorLog::schemaReady();

        // 1. Tizim xatoliklari statistikasi va ro'yxati
        $errorSummary = [
            'unresolved_total' => 0,
            'unresolved_critical' => 0,
            'unresolved_warning' => 0,
            'last_24h_occurrences' => 0,
            'last_7d_groups' => 0,
            'resolved_total' => 0,
            'total_404' => 0,
            'affected_users_7d' => 0,
        ];

        $errorLogs = null;
        $topErrorUrls = collect();

        if ($errorSchemaReady) {
            $errorSummary = [
                'unresolved_total' => SystemErrorLog::query()->unresolved()->count(),
                'unresolved_critical' => SystemErrorLog::query()->unresolved()->where('status_code', '>=', 500)->count(),
                'unresolved_warning' => SystemErrorLog::query()->unresolved()->where('status_code', '<', 500)->count(),
                'last_24h_occurrences' => (int) SystemErrorLog::query()
                    ->where('last_seen_at', '>=', now()->subDay())
                    ->sum('occurrences_count'),
                'last_7d_groups' => SystemErrorLog::query()
                    ->where('last_seen_at', '>=', now()->subDays(7))
                    ->count(),
                'resolved_total' => SystemErrorLog::query()->where('is_resolved', true)->count(),
                'total_404' => SystemErrorLog::query()->where('status_code', 404)->count(),
                'affected_users_7d' => SystemErrorLog::query()
                    ->where('last_seen_at', '>=', now()->subDays(7))
                    ->whereNotNull('user_id')
                    ->distinct('user_id')
                    ->count('user_id'),
            ];

            $logsBuilder = SystemErrorLog::query()
                ->with(['user:id,name,email,role_id', 'user.roleRelation:id,label,name', 'resolver:id,name']);

            if ($errorStatus === 'unresolved') {
                $logsBuilder->where('is_resolved', false);
            } elseif ($errorStatus === 'resolved') {
                $logsBuilder->where('is_resolved', true);
            }

            if ($errorLevel === 'critical') {
                $logsBuilder->where('status_code', '>=', 500);
            } elseif ($errorLevel === 'warning') {
                $logsBuilder->where('status_code', '<', 500);
            }

            if ($errorQuery !== '') {
                $logsBuilder->where(function ($w) use ($errorQuery): void {
                    $w->where('message', 'like', '%'.$errorQuery.'%')
                        ->orWhere('exception_class', 'like', '%'.$errorQuery.'%')
                        ->orWhere('url', 'like', '%'.$errorQuery.'%')
                        ->orWhere('file', 'like', '%'.$errorQuery.'%')
                        ->orWhere('ip_address', 'like', '%'.$errorQuery.'%')
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$errorQuery.'%')->orWhere('email', 'like', '%'.$errorQuery.'%'));
                });
            }

            $errorLogs = $logsBuilder
                ->orderByDesc('last_seen_at')
                ->paginate(15)
                ->withQueryString();

            $topErrorUrls = SystemErrorLog::query()
                ->select('url', 'status_code', DB::raw('SUM(occurrences_count) as hits'), DB::raw('COUNT(*) as groups_count'))
                ->whereNotNull('url')
                ->where('last_seen_at', '>=', now()->subDays($periodDays))
                ->groupBy('url', 'status_code')
                ->orderByDesc('hits')
                ->take(6)
                ->get();
        }

        // 2. N-kunlik trafik, ro'yxatdan o'tish va xatoliklar dinamikasi
        $timeline = [];
        $periodViews = 0;
        $periodUniques = 0;
        $periodNewUsers = 0;
        $periodErrors = 0;

        for ($i = $periodDays - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();

            $visit = DailySiteVisit::query()->where('date', $dateStr)->first();
            $views = (int) ($visit?->page_views ?? 0);
            $uniques = (int) ($visit?->unique_visitors ?? 0);
            $newUsers = User::query()->whereDate('created_at', $dateStr)->count();
            $dayErrors = $errorSchemaReady
                ? (int) SystemErrorLog::query()->whereDate('last_seen_at', $dateStr)->sum('occurrences_count')
                : 0;

            $periodViews += $views;
            $periodUniques += $uniques;
            $periodNewUsers += $newUsers;
            $periodErrors += $dayErrors;

            $timeline[] = [
                'label' => $date->translatedFormat('j-M'),
                'date' => $dateStr,
                'views' => $views,
                'uniques' => $uniques,
                'new_users' => $newUsers,
                'errors' => $dayErrors,
            ];
        }

        // 3. Qurilmalar va foydalanuvchi faolligi tahlili (oxirgi N kun)
        $since = now()->subDays($periodDays);
        $activeUsers24h = UserActivity::query()
            ->where('occurred_at', '>=', now()->subDay())
            ->distinct('user_id')
            ->count('user_id');

        $deviceRows = UserActivity::query()
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->where('occurred_at', '>=', $since)
            ->groupBy('device_type')
            ->pluck('total', 'device_type');

        $devices = [
            'mobile' => (int) ($deviceRows['mobile'] ?? 0),
            'desktop' => (int) ($deviceRows['desktop'] ?? 0),
            'tablet' => (int) ($deviceRows['tablet'] ?? 0),
        ];

        $activityByType = UserActivity::query()
            ->select('type', DB::raw('COUNT(*) as total'))
            ->where('occurred_at', '>=', $since)
            ->groupBy('type')
            ->orderByDesc('total')
            ->take(8)
            ->get()
            ->map(fn ($row) => [
                'type' => $row->type,
                'label' => UserActivity::TYPES[$row->type]['label'] ?? ucfirst(str_replace('_', ' ', (string) $row->type)),
                'icon' => UserActivity::TYPES[$row->type]['icon'] ?? 'fa-circle',
                'total' => (int) $row->total,
            ]);

        $recentActivities = UserActivity::query()
            ->with(['user:id,name,role_id', 'user.roleRelation:id,label'])
            ->latest('occurred_at')
            ->take(12)
            ->get();

        // 4. Eng mashhur kontent va faollik ko'rsatkichlari
        $engagement = [
            'period_views' => $periodViews,
            'period_uniques' => $periodUniques,
            'period_new_users' => $periodNewUsers,
            'period_errors' => $periodErrors,
            'active_users_24h' => $activeUsers24h,
            'period_exam_submissions' => Result::query()->where('created_at', '>=', $since)->count(),
            'period_comments' => Comment::query()->where('created_at', '>=', $since)->count(),
            'period_chat_messages' => ChatMessage::query()->where('created_at', '>=', $since)->count(),
            'period_ai_questions' => AiInteraction::query()->where('created_at', '>=', $since)->count(),
        ];

        $topPosts = Post::query()->select('id', 'title', 'views')->orderByDesc('views')->take(5)->get();
        $topGuides = Guide::query()->select('id', 'title', 'views', 'helpful_yes', 'is_published')->orderByDesc('views')->take(5)->get();
        $topExams = Exam::query()->withCount('results')->orderByDesc('results_count')->take(5)->get();
        $topGames = DavraGame::schemaReady()
            ? DavraGame::query()->approved()->select('id', 'title', 'slug', 'plays_count', 'category_name')->orderByDesc('plays_count')->take(5)->get()
            : collect();

        return view('admin.analytics.index', compact(
            'errorSchemaReady',
            'errorSummary',
            'errorLogs',
            'topErrorUrls',
            'errorLevel',
            'errorStatus',
            'errorQuery',
            'periodDays',
            'timeline',
            'devices',
            'activityByType',
            'recentActivities',
            'engagement',
            'topPosts',
            'topGuides',
            'topExams',
            'topGames',
        ));
    }

    public function toggleResolve(SystemErrorLog $errorLog): RedirectResponse
    {
        $nextState = ! $errorLog->is_resolved;

        $errorLog->update([
            'is_resolved' => $nextState,
            'resolved_by' => $nextState ? auth()->id() : null,
            'resolved_at' => $nextState ? now() : null,
        ]);

        return back()->with(
            'success',
            $nextState ? 'Xatolik "Hal qilindi" deb belgilandi.' : 'Xatolik qayta ochildi.'
        );
    }

    public function destroyError(SystemErrorLog $errorLog): RedirectResponse
    {
        $errorLog->delete();

        return back()->with('success', 'Xatolik yozuvi o‘chirildi.');
    }

    public function clearResolved(): RedirectResponse
    {
        $deleted = SystemErrorLog::query()->where('is_resolved', true)->delete();

        return back()->with('success', "Hal qilingan {$deleted} ta xatolik tozalandi.");
    }

    public function clear404(): RedirectResponse
    {
        $deleted = SystemErrorLog::query()->where('status_code', 404)->delete();

        return back()->with('success', "{$deleted} ta 404 yozuvi tozalandi.");
    }
}
