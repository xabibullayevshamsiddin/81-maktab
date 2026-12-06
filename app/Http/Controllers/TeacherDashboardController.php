<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\TeacherChatMessage;
use App\Models\TeacherComment;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('roleRelation');

        // 1. Ustozning imtihonlari
        $exams = Exam::query()
            ->where('created_by', $user->id)
            ->withCount('questions')
            ->withCount(['results as submitted_results_count' => function ($query) {
                $query->whereIn('status', ['submitted', 'expired']);
            }])
            ->latest()
            ->get();

        $examIds = $exams->pluck('id');

        $totalSubmissions = 0;
        $passedSubmissions = 0;
        $pendingGradingCount = 0;
        $recentResults = collect();

        if ($examIds->isNotEmpty()) {
            $totalSubmissions = Result::query()
                ->whereIn('exam_id', $examIds)
                ->whereIn('status', ['submitted', 'expired'])
                ->count();

            $passedSubmissions = Result::query()
                ->whereIn('exam_id', $examIds)
                ->whereIn('status', ['submitted', 'expired'])
                ->where('passed', true)
                ->count();

            $pendingGradingCount = Answer::query()
                ->whereNull('is_correct_override')
                ->whereNotNull('text_answer')
                ->whereHas('question', fn ($q) => $q->where('question_type', 'text')->whereIn('exam_id', $examIds))
                ->whereHas('result', fn ($q) => $q->whereIn('status', ['submitted', 'expired']))
                ->count();

            $recentResults = Result::query()
                ->whereIn('exam_id', $examIds)
                ->whereIn('status', ['submitted', 'expired'])
                ->with([
                    'user:id,name,first_name,last_name,grade',
                    'exam:id,title,passing_points,total_points',
                ])
                ->latest('submitted_at')
                ->limit(8)
                ->get();
        }

        $examStats = [
            'total' => $exams->count(),
            'active' => $exams->where('is_active', true)->count(),
            'draft' => $exams->where('is_active', false)->count(),
            'submissions' => $totalSubmissions,
            'passed' => $passedSubmissions,
            'pass_rate' => $totalSubmissions > 0 ? (int) round(($passedSubmissions / $totalSubmissions) * 100) : 0,
            'pending_grading' => $pendingGradingCount,
        ];

        // 2. Ustoz yaratgan kurslar
        $courses = Course::query()
            ->where('created_by', $user->id)
            ->with(['teacher:id,full_name,subject,subject_en,image'])
            ->withCount([
                'enrollments as total_enrollments_count',
                'enrollments as pending_enrollments_count' => fn ($q) => $q->where('status', CourseEnrollment::STATUS_PENDING),
                'enrollments as approved_enrollments_count' => fn ($q) => $q->where('status', CourseEnrollment::STATUS_APPROVED),
            ])
            ->latest()
            ->get();

        $courseLimit = $user->isTeacher()
            ? ($user->isDonor() ? $user->donorCourseLimit() : 1)
            : null;

        $courseStats = [
            'total' => $courses->count(),
            'published' => $courses->where('status', Course::STATUS_PUBLISHED)->count(),
            'pending' => $courses->where('status', Course::STATUS_PENDING_VERIFICATION)->count(),
            'draft' => $courses->where('status', Course::STATUS_DRAFT)->count(),
            'limit' => $courseLimit,
        ];

        // 3. Kurs ochish ruxsati holati
        if ($user->isAdmin()) {
            $courseOpenState = 'admin';
        } elseif ($user->hasReachedCourseOpenLimit()) {
            $courseOpenState = 'limit';
        } elseif ($user->hasCourseOpenApproval()) {
            $courseOpenState = 'approved';
        } elseif ($user->hasPendingCourseOpenRequest()) {
            $courseOpenState = 'pending';
        } else {
            $courseOpenState = 'request';
        }

        // 4. Kursga yozilish arizalari (ustoz kurslari bo'yicha)
        $courseIds = $courses->pluck('id');
        $enrollmentStats = [
            'total' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];
        $pendingEnrollments = collect();
        $recentEnrollments = collect();

        if ($courseIds->isNotEmpty()) {
            $enrollmentBase = CourseEnrollment::query()->whereIn('course_id', $courseIds);
            $enrollmentStats = [
                'total' => (clone $enrollmentBase)->count(),
                'pending' => (clone $enrollmentBase)->where('status', CourseEnrollment::STATUS_PENDING)->count(),
                'approved' => (clone $enrollmentBase)->where('status', CourseEnrollment::STATUS_APPROVED)->count(),
                'rejected' => (clone $enrollmentBase)->where('status', CourseEnrollment::STATUS_REJECTED)->count(),
            ];

            $pendingEnrollments = (clone $enrollmentBase)
                ->where('status', CourseEnrollment::STATUS_PENDING)
                ->with(['course:id,title,title_en', 'user:id,name,first_name,last_name,grade,phone'])
                ->latest()
                ->limit(15)
                ->get();

            $recentEnrollments = (clone $enrollmentBase)
                ->where('status', '!=', CourseEnrollment::STATUS_PENDING)
                ->with(['course:id,title,title_en', 'user:id,name,first_name,last_name,grade,phone'])
                ->latest('reviewed_at')
                ->limit(8)
                ->get();
        }

        // 5. Agar ustozning saytdagi ommaviy ustoz kartochkasi ulangan bo'lsa
        $linkedTeacherProfile = Teacher::query()
            ->where('user_id', $user->id)
            ->first();
        $linkedTeacherCommentsCount = $linkedTeacherProfile
            ? TeacherComment::query()->where('teacher_id', $linkedTeacherProfile->id)->count()
            : 0;

        // 6. Ustozlar chati statistikasi
        $teacherChatReady = TeacherChatMessage::schemaReady();
        $teacherChatCount = $teacherChatReady ? TeacherChatMessage::query()->count() : 0;
        $teacherColleaguesCount = User::query()
            ->where('is_active', true)
            ->whereHas('roleRelation', fn ($q) => $q->whereIn('name', [
                Role::NAME_TEACHER,
                Role::NAME_ADMIN,
                Role::NAME_SUPER_ADMIN,
            ]))
            ->count();

        return view('teacher.dashboard', compact(
            'user',
            'exams',
            'examStats',
            'recentResults',
            'courses',
            'courseStats',
            'courseOpenState',
            'enrollmentStats',
            'pendingEnrollments',
            'recentEnrollments',
            'linkedTeacherProfile',
            'linkedTeacherCommentsCount',
            'teacherChatReady',
            'teacherChatCount',
            'teacherColleaguesCount'
        ));
    }
}
