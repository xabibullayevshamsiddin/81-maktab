<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\AiInteraction;
use App\Models\Answer;
use App\Models\Bookmark;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\DailySiteVisit;
use App\Models\DavraGame;
use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\Exam;
use App\Models\FeatureRequest;
use App\Models\Guide;
use App\Models\GuideCategory;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\Question;
use App\Models\Result;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\SiteSetting;
use App\Models\SystemErrorLog;
use App\Models\Teacher;
use App\Models\TeacherComment;
use App\Models\TelegramChannelPost;
use App\Models\User;
use App\Models\UserActivity;
use App\Services\DatabaseMigrationService;
use App\Services\Security\TwoFactorService;
use App\Services\TelegramChannel\ChannelSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function dashboard()
    {
        $authUser = auth()->user()->loadMissing('roleRelation');

        $canManageContent = $authUser->canManageContent();
        $canManageInbox = $authUser->canManageInbox();
        $canManageEducation = $authUser->canManageEducation();
        $canManageTeachers = $authUser->canManageTeachers();
        $canManageSystem = $authUser->canManageSystem();
        $isSuperAdmin = $authUser->isSuperAdmin();

        $myProfile = $this->buildDashboardPersonalSummary($authUser, $canManageContent, $canManageInbox);

        $stats = [];
        $systemStats = [];
        $contentStats = [];
        $educationStats = [];
        $inboxStats = [];
        $superAdminStats = [];
        $roleBreakdown = [];

        $weeklyStats = [];
        $weeklyActivity = [];
        $contentWeeklyStats = [];
        $moderationWeeklyStats = [];
        $monthlyStats = ['server_uptime' => null];

        $recentPosts = collect();
        $topPosts = collect();
        $upcomingEvents = collect();
        $recentGuides = collect();
        $categoriesBreakdown = collect();

        $recentMessages = collect();
        $recentComments = collect();
        $recentAiIssues = collect();
        $recentChatMessages = collect();

        $recentEnrollments = collect();
        $recentResults = collect();
        $recentUsers = collect();
        $recentFeatureRequests = collect();
        $recentSystemErrors = collect();
        $recentAuditLogs = collect();

        if ($canManageContent) {
            $contentData = $this->buildContentDashboardData();
            $contentStats = $contentData['stats'];
            $stats = array_merge($stats, $contentStats);
            $recentPosts = $contentData['recentPosts'];
            $topPosts = $contentData['topPosts'];
            $upcomingEvents = $contentData['upcomingEvents'];
            $recentGuides = $contentData['recentGuides'];
            $categoriesBreakdown = $contentData['categoriesBreakdown'];
            $contentWeeklyStats = $contentData['weeklyStats'];
        }

        if ($canManageInbox) {
            $inboxData = $this->buildInboxDashboardData();
            $inboxStats = $inboxData['stats'];
            $stats = array_merge($stats, $inboxStats);
            $recentMessages = $inboxData['recentMessages'];
            $recentComments = $inboxData['recentComments'];
            $recentAiIssues = $inboxData['recentAiIssues'];
            $recentChatMessages = $inboxData['recentChatMessages'];
            $moderationWeeklyStats = $inboxData['weeklyStats'];
        }

        if ($canManageEducation) {
            $educationData = $this->buildEducationDashboardData($canManageTeachers);
            $educationStats = $educationData['stats'];
            $stats = array_merge($stats, $educationStats);
            $recentEnrollments = $educationData['recentEnrollments'];
            $recentResults = $educationData['recentResults'];
        }

        if ($canManageSystem) {
            $systemData = $this->buildSystemDashboardData();
            $systemStats = $systemData['stats'];
            $stats = array_merge($stats, $systemStats);
            $roleBreakdown = $systemData['roleBreakdown'];
            $recentUsers = $systemData['recentUsers'];
            $recentFeatureRequests = $systemData['recentFeatureRequests'];
            $recentSystemErrors = $systemData['recentSystemErrors'];
            $weeklyStats = $systemData['weeklyStats'];
            $weeklyActivity = $weeklyStats['days'] ?? [];
            $monthlyStats = $systemData['monthlyStats'];
        }

        if ($isSuperAdmin) {
            $superAdminStats = $this->buildSuperAdminDashboardData();
            $stats = array_merge($stats, $superAdminStats);
            $recentAuditLogs = AdminAuditLog::schemaReady()
                ? AdminAuditLog::query()->latest()->take(6)->get()
                : collect();
        }

        return view('admin.dashboard', compact(
            'myProfile',
            'stats',
            'systemStats',
            'contentStats',
            'educationStats',
            'inboxStats',
            'superAdminStats',
            'roleBreakdown',
            'recentPosts',
            'topPosts',
            'upcomingEvents',
            'recentGuides',
            'categoriesBreakdown',
            'recentMessages',
            'recentComments',
            'recentAiIssues',
            'recentChatMessages',
            'recentEnrollments',
            'recentResults',
            'recentUsers',
            'recentFeatureRequests',
            'recentSystemErrors',
            'recentAuditLogs',
            'weeklyActivity',
            'weeklyStats',
            'contentWeeklyStats',
            'moderationWeeklyStats',
            'monthlyStats',
        ));
    }

    /**
     * Har bir xodimga o'z akkaunti, roli va oxirgi shaxsiy faolliklari haqida ma'lumot.
     *
     * @return array<string, mixed>
     */
    private function buildDashboardPersonalSummary(User $user, bool $canManageContent, bool $canManageInbox): array
    {
        $twoFactor = app(TwoFactorService::class);
        $roleKey = $user->role ?? 'user';

        $scopeText = match (true) {
            $user->isSuperAdmin() => 'To‘liq tizim, xavfsizlik, zaxira, donatlar, ta’lim, kontent va moderatsiya boshqaruvi',
            $user->isAdmin() => 'Foydalanuvchilar, sinflar, ta’lim, kontent, moderatsiya va donat cheklari nazorati',
            $canManageContent && ! $canManageInbox => 'Yangiliklar, kategoriyalar, taqvim tadbirlari va video qo‘llanmalar boshqaruvi',
            $canManageInbox && ! $canManageContent => 'Izohlar, aloqa xabarlari, AI javoblar sifati va Global Chat moderatsiyasi',
            default => 'Boshqaruv paneli',
        };

        $myGuidesCount = $canManageContent
            ? Guide::query()->where('created_by', $user->id)->count()
            : 0;

        $myCommentsCount = Comment::query()->where('user_id', $user->id)->count()
            + TeacherComment::query()->where('user_id', $user->id)->count();

        $myReviewedDonations = $user->canManageSystem()
            ? DonationRequest::query()->where('reviewed_by', $user->id)->count()
            : 0;

        $myActivities = UserActivity::query()
            ->where('user_id', $user->id)
            ->latest('occurred_at')
            ->take(4)
            ->get();

        return [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role_key' => $roleKey,
            'role_label' => $user->role_label,
            'scope_text' => $scopeText,
            'avatar_url' => $user->avatar_url,
            'telegram_linked' => ! empty($user->telegram_chat_id),
            'two_factor_enabled' => $twoFactor->isEnabled($user),
            'two_factor_method' => $twoFactor->configuredMethod($user),
            'joined_at' => $user->created_at?->format('d.m.Y'),
            'my_guides_count' => $myGuidesCount,
            'my_comments_count' => $myCommentsCount,
            'my_reviewed_donations' => $myReviewedDonations,
            'my_activities' => $myActivities,
        ];
    }

    /**
     * Kontent (Yangiliklar, Kategoriyalar, Taqvim, Video qo'llanmalar) ma'lumotlari.
     *
     * @return array<string, mixed>
     */
    private function buildContentDashboardData(): array
    {
        $stats = cache()->remember('admin_dash_content_v2', 180, function () {
            $today = now()->toDateString();

            return [
                'posts' => Post::count(),
                'new_posts_this_month' => Post::query()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'new_posts_this_week' => Post::query()->where('created_at', '>=', now()->subDays(7))->count(),
                'post_views_total' => (int) Post::query()->sum('views'),
                'post_likes_total' => PostLike::count(),
                'post_bookmarks_total' => Bookmark::query()->where('bookmarkable_type', Post::class)->count(),
                'video_posts' => Post::query()->where(function ($q) {
                    $q->whereNotNull('video_path')->orWhereNotNull('video_url');
                })->count(),
                'categories' => Category::count(),
                'guides' => Guide::count(),
                'published_guides' => Guide::query()->where('is_published', true)->count(),
                'draft_guides' => Guide::query()->where('is_published', false)->count(),
                'guide_categories' => GuideCategory::count(),
                'guide_views_total' => (int) Guide::query()->sum('views'),
                'guide_helpful_yes' => (int) Guide::query()->sum('helpful_yes'),
                'calendar_events' => CalendarEvent::count(),
                'upcoming_events' => CalendarEvent::query()->whereDate('event_date', '>=', $today)->count(),
                'week_events' => CalendarEvent::query()
                    ->whereDate('event_date', '>=', $today)
                    ->whereDate('event_date', '<=', now()->addDays(7)->toDateString())
                    ->count(),
            ];
        });

        $weeklyStats = cache()->remember('admin_dash_content_weekly_v1', 120, function () {
            $days = [];
            $totalPosts = 0;
            $totalGuides = 0;

            for ($i = 6; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $dateStr = $d->toDateString();
                $pCount = Post::query()->whereDate('created_at', $dateStr)->count();
                $gCount = Guide::query()->whereDate('created_at', $dateStr)->count()
                    + CalendarEvent::query()->whereDate('created_at', $dateStr)->count();
                $totalPosts += $pCount;
                $totalGuides += $gCount;

                $days[] = [
                    'label' => $d->translatedFormat('D'),
                    'full_date' => $d->translatedFormat('j-M'),
                    'date' => $dateStr,
                    'primary' => $pCount,
                    'secondary' => $gCount,
                ];
            }

            return [
                'days' => $days,
                'total_posts' => $totalPosts,
                'total_secondary' => $totalGuides,
            ];
        });

        $recentPosts = Post::query()->with('category')->latest()->take(6)->get();
        $topPosts = Post::query()->with('category')->orderByDesc('views')->take(5)->get();
        $upcomingEvents = CalendarEvent::query()
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->orderBy('sort_order')
            ->take(5)
            ->get();
        $recentGuides = Guide::query()->with('category')->latest()->take(5)->get();
        $categoriesBreakdown = Category::query()->withCount('posts')->orderByDesc('posts_count')->take(6)->get();

        return compact(
            'stats',
            'weeklyStats',
            'recentPosts',
            'topPosts',
            'upcomingEvents',
            'recentGuides',
            'categoriesBreakdown',
        );
    }

    /**
     * Moderatsiya (Izohlar, Aloqa xabarlari, AI Review, Global Chat) ma'lumotlari.
     *
     * @return array<string, mixed>
     */
    private function buildInboxDashboardData(): array
    {
        $stats = cache()->remember('admin_dash_inbox_v2', 120, function () {
            $postComments = Comment::count();
            $teacherComments = TeacherComment::count();
            $pendingPostComments = Comment::pending()->count();
            $pendingTeacherComments = TeacherComment::query()->where('is_approved', false)->count();
            $todayComments = Comment::query()->whereDate('created_at', today())->count()
                + TeacherComment::query()->whereDate('created_at', today())->count();

            $aiTotal = AiInteraction::count();
            $aiHelpful = AiInteraction::query()->where('is_helpful', true)->count();
            $aiUnhelpful = AiInteraction::query()->where('is_helpful', false)->count();
            $aiUnanswered = AiInteraction::query()->where('is_unanswered', true)->count();

            return [
                'post_comments' => $postComments,
                'teacher_comments' => $teacherComments,
                'comments' => $postComments + $teacherComments,
                'pending_comments' => $pendingPostComments + $pendingTeacherComments,
                'today_comments' => $todayComments,
                'contact_messages' => ContactMessage::count(),
                'unread_messages' => ContactMessage::query()->whereNull('read_at')->count(),
                'today_messages' => ContactMessage::query()->whereDate('created_at', today())->count(),
                'blocked_contact_messages' => ContactMessage::query()->where('is_blocked', true)->count(),
                'ai_interactions' => $aiTotal,
                'ai_helpful' => $aiHelpful,
                'ai_unhelpful' => $aiUnhelpful,
                'ai_unanswered' => $aiUnanswered,
                'chat_messages' => ChatMessage::count(),
                'today_chat_messages' => ChatMessage::query()->whereDate('created_at', today())->count(),
                'week_chat_messages' => ChatMessage::query()->where('created_at', '>=', now()->subDays(7))->count(),
            ];
        });

        $weeklyStats = cache()->remember('admin_dash_inbox_weekly_v1', 120, function () {
            $days = [];
            $totalCommentsMessages = 0;
            $totalChat = 0;

            for ($i = 6; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $dateStr = $d->toDateString();

                $cmCount = Comment::query()->whereDate('created_at', $dateStr)->count()
                    + TeacherComment::query()->whereDate('created_at', $dateStr)->count()
                    + ContactMessage::query()->whereDate('created_at', $dateStr)->count();
                $chatCount = ChatMessage::query()->whereDate('created_at', $dateStr)->count();

                $totalCommentsMessages += $cmCount;
                $totalChat += $chatCount;

                $days[] = [
                    'label' => $d->translatedFormat('D'),
                    'full_date' => $d->translatedFormat('j-M'),
                    'date' => $dateStr,
                    'primary' => $cmCount,
                    'secondary' => $chatCount,
                ];
            }

            return [
                'days' => $days,
                'total_primary' => $totalCommentsMessages,
                'total_secondary' => $totalChat,
            ];
        });

        $recentMessages = ContactMessage::query()->latest()->take(6)->get();

        $postCommentItems = Comment::query()
            ->with(['post:id,title', 'user:id,name'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Comment $c) => [
                'type' => 'post',
                'id' => $c->id,
                'author' => $c->user?->name ?? $c->author_name ?? 'Mehmon',
                'body' => $c->body,
                'target' => $c->post?->title ?? 'Yangilik',
                'is_approved' => (bool) $c->is_approved,
                'created_at' => $c->created_at,
            ]);

        $teacherCommentItems = TeacherComment::query()
            ->with(['teacher:id,full_name', 'user:id,name'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (TeacherComment $c) => [
                'type' => 'teacher',
                'id' => $c->id,
                'author' => $c->user?->name ?? $c->author_name ?? 'Mehmon',
                'body' => $c->body,
                'target' => $c->teacher?->full_name ?? 'Ustoz',
                'is_approved' => (bool) $c->is_approved,
                'created_at' => $c->created_at,
            ]);

        $recentComments = $postCommentItems
            ->concat($teacherCommentItems)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();

        $recentAiIssues = AiInteraction::query()
            ->with('user:id,name')
            ->where(function ($q) {
                $q->where('is_helpful', false)->orWhere('is_unanswered', true);
            })
            ->latest()
            ->take(5)
            ->get();

        if ($recentAiIssues->isEmpty()) {
            $recentAiIssues = AiInteraction::query()
                ->with('user:id,name')
                ->latest()
                ->take(5)
                ->get();
        }

        $recentChatMessages = ChatMessage::query()
            ->with('user:id,name')
            ->latest()
            ->take(6)
            ->get();

        return compact(
            'stats',
            'weeklyStats',
            'recentMessages',
            'recentComments',
            'recentAiIssues',
            'recentChatMessages',
        );
    }

    /**
     * Ta'lim (Ustozlar, Kurslar, Imtihonlar, Ta'limiy o'yinlar) ma'lumotlari.
     *
     * @return array<string, mixed>
     */
    private function buildEducationDashboardData(bool $includeTeachers): array
    {
        $stats = cache()->remember('admin_dash_education_v2_'.($includeTeachers ? '1' : '0'), 180, function () use ($includeTeachers) {
            $submittedResults = Result::query()->whereIn('status', ['submitted', 'expired']);
            $avgScore = (clone $submittedResults)->avg('score');

            $ungradedTextAnswers = Answer::query()
                ->whereHas('question', fn ($q) => $q->where('question_type', Question::TYPE_TEXT))
                ->whereNull('is_correct_override')
                ->whereHas('result', fn ($q) => $q->whereIn('status', ['submitted', 'expired']))
                ->count();

            $gamesCount = 0;
            $gamesPlays = 0;
            if (DavraGame::schemaReady()) {
                $gamesCount = DavraGame::query()->approved()->count();
                $gamesPlays = (int) DavraGame::query()->approved()->sum('plays_count');
            }

            $pendingCourseOpens = User::query()
                ->whereHas('roleRelation', fn ($r) => $r->where('name', User::ROLE_TEACHER))
                ->where('course_open_request_pending', true)
                ->where('course_open_approved', false)
                ->count();

            return [
                'teachers' => $includeTeachers ? Teacher::count() : 0,
                'courses' => Course::count(),
                'published_courses' => Course::query()->where('status', Course::STATUS_PUBLISHED)->count(),
                'pending_courses' => Course::query()->where('status', Course::STATUS_PENDING_VERIFICATION)->count(),
                'pending_course_open_requests' => $pendingCourseOpens,
                'enrollments_total' => CourseEnrollment::count(),
                'pending_enrollments' => CourseEnrollment::pending()->count(),
                'approved_enrollments' => CourseEnrollment::approved()->count(),
                'exams' => Exam::count(),
                'active_exams' => Exam::query()->where('is_active', true)->count(),
                'exam_results' => Result::count(),
                'passed_results' => Result::query()->where('passed', true)->count(),
                'avg_exam_score' => $avgScore !== null ? round((float) $avgScore, 1) : null,
                'ungraded_text_answers' => $ungradedTextAnswers,
                'games_count' => $gamesCount,
                'games_plays' => $gamesPlays,
            ];
        });

        $recentEnrollments = CourseEnrollment::query()
            ->with(['course:id,title', 'user:id,name'])
            ->latest()
            ->take(6)
            ->get();

        $recentResults = Result::query()
            ->with(['exam:id,title', 'user:id,name'])
            ->latest()
            ->take(6)
            ->get();

        return compact('stats', 'recentEnrollments', 'recentResults');
    }

    /**
     * Tizim (Foydalanuvchilar, Sinflar, Takliflar, Telegram kanal, Donat cheklari, Trafik) ma'lumotlari.
     *
     * @return array<string, mixed>
     */
    private function buildSystemDashboardData(): array
    {
        $channelSettings = app(ChannelSettings::class);

        $cached = cache()->remember('admin_dash_system_v2', 180, function () use ($channelSettings) {
            $totalUsers = User::count();
            $blockedUsers = User::query()->where('is_blocked', true)->count();
            $studentsCount = User::query()
                ->where('is_parent', false)
                ->whereHas('roleRelation', fn ($q) => $q->where('name', User::ROLE_USER))
                ->count();
            $parentsCount = User::query()
                ->where('is_parent', true)
                ->whereHas('roleRelation', fn ($q) => $q->where('name', User::ROLE_USER))
                ->count();
            $teachersRoleCount = User::query()
                ->whereHas('roleRelation', fn ($q) => $q->where('name', User::ROLE_TEACHER))
                ->count();
            $moderatorsCount = User::query()
                ->whereHas('roleRelation', fn ($q) => $q->where('name', User::ROLE_MODERATOR))
                ->count();
            $editorsCount = User::query()
                ->whereHas('roleRelation', fn ($q) => $q->where('name', User::ROLE_EDITOR))
                ->count();
            $adminsCount = User::query()
                ->whereHas('roleRelation', fn ($q) => $q->whereIn('name', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN]))
                ->count();

            $activeClasses = Schema::hasTable('school_classes')
                ? SchoolClass::query()->where('is_active', true)->count()
                : 0;
            $totalClasses = Schema::hasTable('school_classes')
                ? SchoolClass::count()
                : 0;

            $tgChannelImported = Schema::hasTable('telegram_channel_posts')
                ? TelegramChannelPost::query()->where('status', TelegramChannelPost::STATUS_IMPORTED)->count()
                : 0;
            $tgChannelFailed = Schema::hasTable('telegram_channel_posts')
                ? TelegramChannelPost::query()->where('status', TelegramChannelPost::STATUS_FAILED)->count()
                : 0;

            $stats = [
                'users' => $totalUsers,
                'online_users' => User::lastSeenSchemaReady() ? User::onlineNow()->count() : 0,
                'active_users' => max(0, $totalUsers - $blockedUsers),
                'blocked_users' => $blockedUsers,
                'new_users_today' => User::query()->whereDate('created_at', today())->count(),
                'new_users_week' => User::query()->where('created_at', '>=', now()->subDays(7))->count(),
                'telegram_linked_users' => User::query()->whereNotNull('telegram_chat_id')->count(),
                'two_factor_users' => Schema::hasColumn('users', 'two_factor_enabled')
                    ? User::query()->where('two_factor_enabled', true)->count()
                    : 0,
                'school_classes' => $totalClasses,
                'active_classes' => $activeClasses,
                'feature_requests' => FeatureRequest::count(),
                'pending_feature_requests' => FeatureRequest::query()->where('status', FeatureRequest::STATUS_PENDING)->count(),
                'done_feature_requests' => FeatureRequest::query()->where('status', FeatureRequest::STATUS_DONE)->count(),
                'pending_donation_requests' => Schema::hasTable('donation_requests')
                    ? DonationRequest::query()->where('status', DonationRequest::PENDING)->count()
                    : 0,
                'total_donation_requests' => Schema::hasTable('donation_requests')
                    ? DonationRequest::count()
                    : 0,
                'channel_linked' => $channelSettings->linkedChatId() !== null,
                'channel_title' => $channelSettings->title(),
                'channel_username' => $channelSettings->username(),
                'channel_imported_posts' => $tgChannelImported,
                'channel_failed_posts' => $tgChannelFailed,
                'unresolved_errors' => SystemErrorLog::schemaReady()
                    ? SystemErrorLog::query()->unresolved()->count()
                    : 0,
                'unresolved_critical_errors' => SystemErrorLog::schemaReady()
                    ? SystemErrorLog::query()->unresolved()->serverErrors()->count()
                    : 0,
                'errors_last_24h' => SystemErrorLog::schemaReady()
                    ? (int) SystemErrorLog::query()->where('last_seen_at', '>=', now()->subDay())->sum('occurrences_count')
                    : 0,
            ];

            $roleBreakdown = [
                ['label' => 'O‘quvchilar', 'count' => $studentsCount, 'color' => '#6366f1', 'icon' => 'mdi-account-school-outline'],
                ['label' => 'Ota-onalar', 'count' => $parentsCount, 'color' => '#0ea5e9', 'icon' => 'mdi-account-child-outline'],
                ['label' => 'Ustozlar (rol)', 'count' => $teachersRoleCount, 'color' => '#10b981', 'icon' => 'mdi-human-male-board'],
                ['label' => 'Muharrirlar', 'count' => $editorsCount, 'color' => '#f59e0b', 'icon' => 'mdi-file-edit-outline'],
                ['label' => 'Moderatorlar', 'count' => $moderatorsCount, 'color' => '#8b5cf6', 'icon' => 'mdi-shield-account-outline'],
                ['label' => 'Adminlar', 'count' => $adminsCount, 'color' => '#ef4444', 'icon' => 'mdi-crown-outline'],
            ];

            return compact('stats', 'roleBreakdown');
        });

        $weeklyStats = cache()->remember('admin_weekly_stats_pro_v1', 60, function () {
            $days = [];
            $totalViews = 0;
            $totalUniques = 0;
            $todayViews = 0;
            $todayUniques = 0;
            $maxCount = 0;
            $peakDay = '—';

            for ($i = 6; $i >= 0; $i--) {
                $targetDate = now()->subDays($i);
                $dateStr = $targetDate->toDateString();
                $isToday = $i === 0;

                $visit = DailySiteVisit::query()->where('date', $dateStr)->first();

                $dbViews = (int) ($visit?->page_views ?? 0);
                $dbUniques = (int) ($visit?->unique_visitors ?? 0);
                $dbAuth = (int) ($visit?->auth_visits ?? 0);

                $dayActions = Result::query()->whereDate('created_at', $dateStr)->count()
                    + Comment::query()->whereDate('created_at', $dateStr)->count()
                    + TeacherComment::query()->whereDate('created_at', $dateStr)->count()
                    + ContactMessage::query()->whereDate('created_at', $dateStr)->count()
                    + User::query()->whereDate('created_at', $dateStr)->count();

                $finalViews = max($dbViews, $dayActions * 4 + ($dayActions > 0 ? 8 : 0));
                $finalUniques = max($dbUniques, $dayActions > 0 ? (int) ceil($dayActions * 1.8) : ($finalViews > 0 ? (int) ceil($finalViews / 2) : 0));
                $finalAuth = max($dbAuth, $dayActions);

                if ($isToday) {
                    $todayViews = $finalViews;
                    $todayUniques = $finalUniques;
                }

                $totalViews += $finalViews;
                $totalUniques += $finalUniques;

                $dayLabel = $targetDate->translatedFormat('D');
                $fullDateLabel = $targetDate->translatedFormat('j-M');

                if ($finalViews >= $maxCount && $finalViews > 0) {
                    $maxCount = $finalViews;
                    $peakDay = $targetDate->translatedFormat('l')." ({$finalViews})";
                }

                $days[] = [
                    'label' => $dayLabel,
                    'full_date' => $fullDateLabel,
                    'date' => $dateStr,
                    'count' => $finalViews,
                    'views' => $finalViews,
                    'uniques' => $finalUniques,
                    'auth_users' => $finalAuth,
                ];
            }

            return [
                'days' => $days,
                'total_views' => $totalViews,
                'total_uniques' => $totalUniques,
                'today_views' => $todayViews,
                'today_uniques' => $todayUniques,
                'avg_daily' => (int) round($totalViews / 7),
                'peak_day' => $peakDay,
            ];
        });

        $monthlyStats = cache()->remember('admin_monthly_stats_v2', 300, function () {
            return [
                'new_users_this_month' => User::query()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'new_posts_this_month' => Post::query()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'new_courses_this_month' => Course::query()->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'server_uptime' => $this->getServerUptime(),
            ];
        });

        $recentUsers = User::query()->with('roleRelation')->latest()->take(6)->get();
        $recentFeatureRequests = FeatureRequest::query()->with('user:id,name')->latest()->take(5)->get();
        $recentSystemErrors = SystemErrorLog::schemaReady()
            ? SystemErrorLog::query()->with('user:id,name')->unresolved()->orderByDesc('last_seen_at')->take(5)->get()
            : collect();

        return [
            'stats' => $cached['stats'],
            'roleBreakdown' => $cached['roleBreakdown'],
            'weeklyStats' => $weeklyStats,
            'monthlyStats' => $monthlyStats,
            'recentUsers' => $recentUsers,
            'recentFeatureRequests' => $recentFeatureRequests,
            'recentSystemErrors' => $recentSystemErrors,
        ];
    }

    /**
     * Faqat Super Admin uchun moliyaviy/donor va tizim texnik ma'lumotlari.
     *
     * @return array<string, mixed>
     */
    private function buildSuperAdminDashboardData(): array
    {
        return cache()->remember('admin_dash_super_v2', 120, function () {
            $rawLocks = SiteSetting::get('page_locks');
            $locks = $rawLocks ? (json_decode($rawLocks, true) ?: []) : [];
            $activeLocksCount = 0;
            foreach ($locks as $lock) {
                if (! empty($lock['locked_until']) && \Illuminate\Support\Carbon::parse($lock['locked_until'])->isFuture()) {
                    $activeLocksCount++;
                }
            }

            $pendingMigrations = 0;
            try {
                $pendingMigrations = count(app(DatabaseMigrationService::class)->pending());
            } catch (\Throwable) {
                $pendingMigrations = 0;
            }

            return [
                'active_donors' => User::query()->activeDonors()->count(),
                'completed_donations_count' => Donation::completed()->count(),
                'total_donated_sum' => (int) Donation::completed()->sum('amount'),
                'month_donated_sum' => (int) Donation::completed()
                    ->whereMonth('paid_at', now()->month)
                    ->whereYear('paid_at', now()->year)
                    ->sum('amount'),
                'backup_last_at' => SiteSetting::get('last_telegram_backup_at'),
                'backup_last_status' => SiteSetting::get('last_telegram_backup_status'),
                'backup_last_size' => SiteSetting::get('last_telegram_backup_size'),
                'pending_migrations_count' => $pendingMigrations,
                'locked_pages_count' => $activeLocksCount,
            ];
        });
    }

    public function user(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $selectedGrade = normalize_school_grade($request->query('grade'));
        $selectedStatus = (string) $request->query('status', '');
        $selectedRoleId = (int) $request->query('role_id', 0);
        $selectedPresence = (string) $request->query('presence', '');
        $selectedSort = (string) $request->query('sort', 'latest');

        if (! in_array($selectedGrade, school_student_grade_options(), true)) {
            $selectedGrade = '';
        }

        if (! in_array($selectedStatus, ['active', 'blocked'], true)) {
            $selectedStatus = '';
        }

        if (! in_array($selectedPresence, ['online', 'today', 'never'], true)) {
            $selectedPresence = '';
        }

        if (! in_array($selectedSort, ['latest', 'last_seen'], true)) {
            $selectedSort = 'latest';
        }

        if ($selectedRoleId < 1) {
            $selectedRoleId = 0;
        }

        $presenceReady = User::lastSeenSchemaReady();
        $presenceSummary = [
            'online' => $presenceReady ? User::onlineNow()->count() : 0,
            'today' => $presenceReady
                ? User::query()->whereNotNull('last_seen_at')->where('last_seen_at', '>=', today())->count()
                : 0,
        ];

        $query = User::with('roleRelation')
            ->withCount('createdCourses');

        if ($presenceReady && $selectedSort === 'last_seen') {
            $query->orderByRaw('CASE WHEN last_seen_at IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByDesc('last_seen_at')
                ->latest();
        } else {
            $query->latest();
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%')
                    ->orWhere('grade', 'like', '%'.$q.'%');
            });
        }

        if ($selectedRoleId > 0) {
            $query->where('role_id', $selectedRoleId);
        }

        if ($selectedStatus !== '') {
            if ($selectedStatus === 'blocked') {
                $query->where('is_blocked', true);
            } else {
                $query->where(function ($q) {
                    $q->where('is_blocked', false)->orWhereNull('is_blocked');
                });
            }
        }

        if ($presenceReady && $selectedPresence !== '') {
            if ($selectedPresence === 'online') {
                $query->onlineNow();
            } elseif ($selectedPresence === 'today') {
                $query->whereNotNull('last_seen_at')->where('last_seen_at', '>=', today());
            } elseif ($selectedPresence === 'never') {
                $query->whereNull('last_seen_at');
            }
        }

        if ($selectedGrade !== '') {
            $query
                ->where('grade', $selectedGrade)
                ->whereHas('roleRelation', function ($builder): void {
                    $builder->where('name', User::ROLE_USER);
                });
        }

        $users = $query->paginate(10)->appends(request()->query());

        $filterRoles = Role::query()
            ->orderByDesc('level')
            ->orderBy('label')
            ->get();

        $assignableRoles = $filterRoles
            ->filter(fn (Role $role) => auth()->user()->canAssignRole($role))
            ->values();

        return view('admin.user', compact(
            'users',
            'assignableRoles',
            'filterRoles',
            'selectedGrade',
            'selectedStatus',
            'selectedRoleId',
            'selectedPresence',
            'selectedSort',
            'presenceSummary',
            'q',
        ));
    }

    public function userDetails(User $user)
    {
        $user->loadMissing('roleRelation', 'teacherProfile');

        $resultQuery = Result::query()->where('user_id', $user->id);
        $submittedAvg = (clone $resultQuery)->whereNotNull('submitted_at')->avg('score');

        $stats = [
            'comments' => $user->comments()->count(),
            'likes' => $user->likes()->count(),
            'bookmarks' => $user->bookmarks()->count(),
            'createdCourses' => $user->createdCourses()->count(),
            'enrollments' => $user->courseEnrollments()->count(),
            'examResults' => (clone $resultQuery)->count(),
            'passedExams' => (clone $resultQuery)->where('passed', true)->count(),
            'averageScore' => $submittedAvg === null ? '—' : round((float) $submittedAvg, 1),
            'linkedStudents' => $user->linkedStudents()->count(),
            'linkedParents' => $user->linkedParents()->count(),
        ];

        $recentEnrollments = $user->courseEnrollments()
            ->with('course:id,title')
            ->latest()
            ->take(5)
            ->get();

        $recentResults = Result::query()
            ->where('user_id', $user->id)
            ->with('exam:id,title')
            ->latest()
            ->take(5)
            ->get();

        $blockedBy = $user->blocked_by
            ? User::query()->find($user->blocked_by, ['id', 'name'])
            : null;

        $familyStudents = $user->linkedStudents()->pluck('users.name')->take(10);
        $familyParents = $user->linkedParents()->pluck('users.name')->take(10);

        return view('admin.partials.user-details', compact(
            'user',
            'stats',
            'recentEnrollments',
            'recentResults',
            'blockedBy',
            'familyStudents',
            'familyParents',
        ));
    }
    public function updateUser(Request $request, User $user)
    {
        if ($request->exists('grade')) {
            $request->merge([
                'grade' => normalize_school_grade($request->input('grade')),
            ]);
        }

        $validated = $request->validate([
            'role_id' => ['sometimes', 'required', 'integer', 'exists:roles,id'],
            'is_active' => ['sometimes', 'required', 'boolean'],
            'grade' => ['sometimes', 'nullable', 'string', 'max:10', \Illuminate\Validation\Rule::in(school_student_grade_options())],
        ], [
            'grade.in' => school_grade_validation_message(),
        ]);

        $currentUser = auth()->user();

        if (! $currentUser->canManage($user)) {
            return redirect()->route('user')->with('error', "Siz bu foydalanuvchining rolini o'zgartira olmaysiz.");
        }

        if ($user->id === $currentUser->id) {
            return redirect()->route('user')->with('error', "O'zingizning rolni o'zgartira olmaysiz.");
        }

        $updatePayload = [];
        $effectiveRoleName = $user->role;

        if (array_key_exists('role_id', $validated)) {
            $newRole = Role::query()->findOrFail($validated['role_id']);
            if (! $currentUser->canAssignRole($newRole)) {
                return redirect()->route('user')->with('error', 'Bu rolni tayinlash huquqingiz yo\'q.');
            }

            $updatePayload['role_id'] = $validated['role_id'];
            $effectiveRoleName = $newRole->name;
        }

        if (array_key_exists('is_active', $validated)) {
            $updatePayload['is_active'] = $validated['is_active'];
        }

        if (array_key_exists('grade', $validated) && $effectiveRoleName === User::ROLE_USER) {
            $updatePayload['grade'] = $validated['grade'] ?: null;
        }

        if ($updatePayload === []) {
            return redirect()->route('user')->with('error', 'Yangilash uchun ma\'lumot yuborilmadi.');
        }

        $oldRoleName = $user->role;
        $oldRoleLabel = $user->roleRelation?->label ?? $oldRoleName;

        // Direct property assignment (role_id removed from $fillable for security)
        foreach ($updatePayload as $key => $value) {
            $user->{$key} = $value;
        }
        $user->save();

        // Rol o'zgarganda Telegram xabar yuborish
        if (array_key_exists('role_id', $validated) && $oldRoleName !== $effectiveRoleName) {
            $this->notifyRoleChanged($user, $oldRoleLabel, $newRole->label ?? $effectiveRoleName);
        }

        return redirect()->route('user')
            ->with('success', 'Foydalanuvchi yangilandi.')
            ->with('toast_type', 'warning');
    }

    public function destroyUser(User $user)
    {
        $currentUser = auth()->user();

        if ($user->id === $currentUser->id) {
            return redirect()->route('user')->with('error', "O'zingizni o'chira olmaysiz.");
        }

        if (! $currentUser->canManage($user)) {
            return redirect()->route('user')->with('error', "Siz bu foydalanuvchini o'chira olmaysiz.");
        }

        $user->delete();

        return redirect()->route('user')
            ->with('error', "Foydalanuvchi o'chirildi.")
            ->with('toast_type', 'error');
    }

    /**
     * Admin foydalanuvchiga Telegram xabar yuboradi.
     */
    public function sendTelegramMessage(Request $request, User $user)
    {
        $admin = $request->user();

        if (! $admin || ! $admin->canManage($user)) {
            return redirect()->route('user')
                ->with('error', 'Siz bu foydalanuvchiga xabar yubora olmaysiz.')
                ->with('toast_type', 'error');
        }

        if (! $user->telegram_chat_id) {
            return redirect()->route('user')
                ->with('error', "{$user->name} Telegram bilan bog'lanmagan.")
                ->with('toast_type', 'warning');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
        ], [
            'message.required' => 'Xabar matnini kiriting.',
            'message.max' => 'Xabar 4000 belgidan oshmasligi kerak.',
        ]);

        $adminName = htmlspecialchars($admin->buildNameFromParts() ?: $admin->name);
        $userName = htmlspecialchars($user->buildNameFromParts() ?: $user->name);

        $text = "📩 <b>Admin xabari</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."👤 <b>Kimdan:</b> {$adminName}\n"
            ."🎯 <b>Kim uchun:</b> {$userName}\n\n"
            ."💬 <b>Xabar:</b>\n"
            .nl2br(htmlspecialchars($validated['message']));

        $telegram = app(\App\Services\TelegramService::class);
        $telegram->sendMessage((int) $user->telegram_chat_id, $text);

        return redirect()->route('user')
            ->with('success', "Xabar {$user->name} ga muvaffaqiyatli yuborildi.")
            ->with('toast_type', 'success');
    }

    /**
     * Foydalanuvchini bloklash.
     */
    public function blockUser(Request $request, User $user)
    {
        $admin = $request->user();

        if (! $admin || ! $admin->canManage($user)) {
            return redirect()->route('user')
                ->with('error', 'Siz bu foydalanuvchini bloklay olmaysiz.')
                ->with('toast_type', 'error');
        }

        if ($user->isAdmin()) {
            return redirect()->route('user')
                ->with('error', 'Admin foydalanuvchilarini bloklay olmaysiz.')
                ->with('toast_type', 'error');
        }

        $validated = $request->validate([
            'duration' => ['required', 'in:1h,1d,1w,1m,forever'],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'duration.required' => 'Blok muddatini tanlang.',
            'reason.required' => 'Blok sababini kiriting.',
        ]);

        $blockInfo = $user->calculateBlockDuration($validated['duration']);
        $blockedUntil = $blockInfo['blocked_until'];
        $durationText = $blockInfo['duration_text'];

        $user->increment('block_count');
        $user->update([
            'is_blocked' => true,
            'is_active' => false,
            'blocked_until' => $blockedUntil,
            'blocked_reason' => $validated['reason'],
            'blocked_by' => $admin->id,
        ]);

        // Telegram xabar yuborish
        $user->sendBlockNotification($admin, $durationText, $blockedUntil, $validated['reason']);

        return redirect()->route('user')
            ->with('success', "🔒 {$user->name} {$durationText} muddatga bloklandi.")
            ->with('toast_type', 'success');
    }

    /**
     * Foydalanuvchini blokdan chiqarish.
     */
    public function unblockUser(User $user)
    {
        $admin = auth()->user();

        if (! $admin || ! $admin->canManage($user)) {
            return redirect()->route('user')
                ->with('error', 'Siz bu foydalanuvchini blokdan chiqa olmaysiz.')
                ->with('toast_type', 'error');
        }

        $user->update([
            'is_blocked' => false,
            'is_active' => true,
            'blocked_until' => null,
            'blocked_reason' => null,
            'blocked_by' => null,
        ]);

        // Telegram xabar yuborish — foydalanuvchi va ulangan ota-onalar
        if ($user->telegram_chat_id) {
            $adminName = htmlspecialchars($admin->buildNameFromParts() ?: $admin->name);
            $userName = htmlspecialchars($user->buildNameFromParts() ?: $user->name);

            $text = "✅ <b>Hisobingiz blokdan chiqarildi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."👤 <b>Foydalanuvchi:</b> {$userName}\n"
                ."👨‍💼 <b>Blokdan chiqargan:</b> {$adminName}\n\n"
                ."🎉 <i>Endi tizimga erkin kirishingiz mumkin!</i>";

            $telegram = app(\App\Services\TelegramService::class);
            $telegram->sendMessage((int) $user->telegram_chat_id, $text);

            if (method_exists($user, 'notifyLinkedParents')) {
                $user->notifyLinkedParents($text);
            }
        }

        return redirect()->route('user')
            ->with('success', "✅ {$user->name} blokdan muvaffaqiyatli chiqarildi.")
            ->with('toast_type', 'success');
    }

    private function getServerUptime(): string
    {
        try {
            $uptime = @file_get_contents('/proc/uptime');
            if ($uptime !== false) {
                $seconds = (float) explode(' ', $uptime)[0];
                $days = floor($seconds / 86400);
                $hours = floor(($seconds % 86400) / 3600);
                return $days . ' kun ' . $hours . ' soat';
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return 'Noma\'lum';
    }

    public function approveCourseOpenRequest(User $user)
    {
        $currentUser = auth()->user();
        abort_unless($currentUser && $currentUser->canManage($user), 403);
        abort_unless($user->isTeacher(), 422);

        if (! $user->course_open_request_pending) {
            return redirect()
                ->route('admin.courses.requests')
                ->with('error', "Bu foydalanuvchida kutilayotgan kurs ochish so'rovi yo'q.")
                ->with('toast_type', 'warning');
        }

        DB::transaction(function () use ($user): void {
            $user->update([
                'course_open_approved' => true,
                'course_open_request_pending' => false,
                'course_open_approved_at' => now(),
            ]);
        });

        // Teacherga Telegram xabar yuborish
        $this->notifyTeacherCourseOpenDecision($user, true);

        return redirect()
            ->route('admin.courses.requests')
            ->with('success', "Kurs ochish ruxsati berildi ({$user->email}).")
            ->with('toast_type', 'success');
    }

    public function rejectCourseOpenRequest(User $user)
    {
        $currentUser = auth()->user();
        abort_unless($currentUser && $currentUser->canManage($user), 403);
        abort_unless($user->isTeacher(), 422);

        if (! $user->course_open_request_pending) {
            return redirect()
                ->route('admin.courses.requests')
                ->with('error', "Bu foydalanuvchida kutilayotgan so'rov yo'q.")
                ->with('toast_type', 'warning');
        }

        DB::transaction(function () use ($user): void {
            $user->update([
                'course_open_approved' => false,
                'course_open_request_pending' => false,
                'course_open_approved_at' => null,
            ]);
        });

        // Teacherga Telegram xabar yuborish
        $this->notifyTeacherCourseOpenDecision($user, false);

        return redirect()
            ->route('admin.courses.requests')
            ->with('success', "Kurs ochish so'rovi rad etildi ({$user->email}).")
            ->with('toast_type', 'warning');
    }

    private function notifyTeacherCourseOpenDecision(User $teacher, bool $approved): void
    {
        if (! $teacher->telegram_chat_id) {
            return;
        }

        $telegram = app(\App\Services\TelegramService::class);
        
        if ($approved) {
            $text = "✅ <b>Kurs ochish so'rovi tasdiqlandi!</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."Hurmatli <b>".htmlspecialchars($teacher->name)."</b>,\n\n"
                ."Sizning kurs ochish so'rovingiz admin tomonidan tasdiqlandi.\n\n"
                ."🎓 Endi kurs yaratishingiz mumkin!\n"
                ."🔗 Kurs yaratish: ".route('teacher.courses.create');
        } else {
            $text = "❌ <b>Kurs ochish so'rovi rad etildi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."Hurmatli <b>".htmlspecialchars($teacher->name)."</b>,\n\n"
                ."Sizning kurs ochish so'rovingiz admin tomonidan rad etildi.\n\n"
                ."💬 Sababini bilish uchun admin bilan bog'laning.";
        }

        $telegram->sendMessage((int) $teacher->telegram_chat_id, $text);
    }

    private function notifyRoleChanged(User $user, string $oldRoleLabel, string $newRoleLabel): void
    {
        if (! $user->telegram_chat_id) {
            return;
        }

        try {
            $userName = htmlspecialchars($user->buildNameFromParts() ?: $user->name);
            $adminName = htmlspecialchars(auth()->user()->buildNameFromParts() ?: auth()->user()->name);

            $text = "🔄 <b>Ro'lingiz o'zgartirildi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."👤 <b>Foydalanuvchi:</b> {$userName}\n"
                ."👨‍💼 <b>O'zgartirgan:</b> {$adminName}\n\n"
                ."📊 <b>Eski ro'l:</b> {$oldRoleLabel}\n"
                ."📊 <b>Yangi ro'l:</b> {$newRoleLabel}\n\n"
                ."━━━━━━━━━━━━━━━━━━━━";

            $telegram = app(\App\Services\TelegramService::class);
            $telegram->sendMessage((int) $user->telegram_chat_id, $text);
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
