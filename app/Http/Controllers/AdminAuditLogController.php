<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $schemaReady = AdminAuditLog::schemaReady();

        $q = trim((string) $request->query('q', ''));
        $actorId = (int) $request->query('actor_id', 0);
        $category = (string) $request->query('category', '');
        $severity = (string) $request->query('severity', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');

        $summary = [
            'today_total' => 0,
            'week_total' => 0,
            'week_danger' => 0,
            'week_warning' => 0,
            'all_total' => 0,
        ];
        $topActors = collect();
        $categoryStats = collect();
        $logs = null;

        $staffUsers = User::query()
            ->with('roleRelation:id,name,label')
            ->whereHas('roleRelation', fn ($r) => $r->whereIn('name', [
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN,
                User::ROLE_EDITOR,
                User::ROLE_MODERATOR,
            ]))
            ->orderBy('name')
            ->get(['id', 'name', 'role_id']);

        if ($schemaReady) {
            $weekAgo = now()->subDays(7);

            $summary = [
                'today_total' => AdminAuditLog::query()->whereDate('created_at', today())->count(),
                'week_total' => AdminAuditLog::query()->where('created_at', '>=', $weekAgo)->count(),
                'week_danger' => AdminAuditLog::query()->where('created_at', '>=', $weekAgo)->where('severity', AdminAuditLog::SEVERITY_DANGER)->count(),
                'week_warning' => AdminAuditLog::query()->where('created_at', '>=', $weekAgo)->where('severity', AdminAuditLog::SEVERITY_WARNING)->count(),
                'all_total' => AdminAuditLog::count(),
            ];

            $topActors = AdminAuditLog::query()
                ->select('actor_id', 'actor_name', 'actor_role', DB::raw('COUNT(*) as actions_count'), DB::raw('MAX(created_at) as last_action_at'))
                ->where('created_at', '>=', $weekAgo)
                ->groupBy('actor_id', 'actor_name', 'actor_role')
                ->orderByDesc('actions_count')
                ->take(6)
                ->get();

            $categoryStats = AdminAuditLog::query()
                ->select('category', DB::raw('COUNT(*) as total'))
                ->where('created_at', '>=', $weekAgo)
                ->groupBy('category')
                ->orderByDesc('total')
                ->get();

            $builder = AdminAuditLog::query()->with(['actor:id,name,role_id', 'actor.roleRelation:id,label,name']);

            if ($actorId > 0) {
                $builder->where('actor_id', $actorId);
            }
            if ($category !== '' && array_key_exists($category, AdminAuditLog::CATEGORIES)) {
                $builder->where('category', $category);
            }
            if (in_array($severity, [AdminAuditLog::SEVERITY_INFO, AdminAuditLog::SEVERITY_WARNING, AdminAuditLog::SEVERITY_DANGER], true)) {
                $builder->where('severity', $severity);
            }
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                $builder->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $builder->whereDate('created_at', '<=', $dateTo);
            }
            if ($q !== '') {
                $builder->where(function ($w) use ($q): void {
                    $w->where('summary', 'like', '%'.$q.'%')
                        ->orWhere('actor_name', 'like', '%'.$q.'%')
                        ->orWhere('target_label', 'like', '%'.$q.'%')
                        ->orWhere('action', 'like', '%'.$q.'%')
                        ->orWhere('url', 'like', '%'.$q.'%')
                        ->orWhere('ip_address', 'like', '%'.$q.'%');
                });
            }

            $logs = $builder->latest()->paginate(20)->withQueryString();
        }

        $categories = AdminAuditLog::CATEGORIES;

        return view('admin.audit-logs.index', compact(
            'schemaReady',
            'summary',
            'topActors',
            'categoryStats',
            'logs',
            'staffUsers',
            'categories',
            'q',
            'actorId',
            'category',
            'severity',
            'dateFrom',
            'dateTo',
        ));
    }

    public function prune(): RedirectResponse
    {
        if (! AdminAuditLog::schemaReady()) {
            return back()->with('error', 'Audit jadvali mavjud emas.');
        }

        $deleted = AdminAuditLog::query()
            ->where('created_at', '<', now()->subDays(90))
            ->delete();

        return back()->with('success', "90 kundan eski {$deleted} ta audit qaydi tozalandi.");
    }
}
