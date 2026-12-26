<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCourseEnrollmentController extends Controller
{
    public function indexAll(Request $request)
    {
        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && $user->isAdmin(), 403);

        $status = $request->query('status');
        $query = CourseEnrollment::query()
            ->with(['course.teacher', 'course.creator', 'user', 'reviewer'])
            ->latest();

        if (in_array($status, [CourseEnrollment::STATUS_PENDING, CourseEnrollment::STATUS_APPROVED, CourseEnrollment::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        }

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->whereHas('user', function ($u) use ($q): void {
                    $u->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('phone', 'like', '%'.$q.'%');
                })->orWhereHas('course', function ($c) use ($q): void {
                    $c->where('title', 'like', '%'.$q.'%');
                })
                    ->orWhere('contact_phone', 'like', '%'.$q.'%')
                    ->orWhere('grade', 'like', '%'.$q.'%')
                    ->orWhere('subject_level', 'like', '%'.$q.'%');
            });
        }

        $enrollments = $query->paginate(30)->appends(request()->query());

        $pendingCount = CourseEnrollment::query()
            ->where('status', CourseEnrollment::STATUS_PENDING)
            ->count();

        return view('admin.course-enrollments.index', compact('enrollments', 'pendingCount'));
    }

    public function index(Request $request, Course $course)
    {
        $this->authorizeManageCourse($course);

        $course->load('teacher');

        $q = trim((string) $request->query('q', ''));

        $enrollmentQuery = $course->enrollments()
            ->with(['user', 'reviewer'])
            ->latest();

        if ($q !== '') {
            $enrollmentQuery->whereHas('user', function ($u) use ($q): void {
                $u->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%');
            });
        }

        $enrollments = $enrollmentQuery->paginate(10)->appends(request()->query());

        return view('admin.courses.enrollments', compact('course', 'enrollments'));
    }

    public function approve(Request $request, Course $course, CourseEnrollment $enrollment)
    {
        $this->authorizeManageCourse($course);
        abort_unless((int) $enrollment->course_id === (int) $course->id, 404);
        abort_unless($enrollment->isPending(), 422);

        $enrollment->update([
            'status' => CourseEnrollment::STATUS_APPROVED,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // O'quvchiga va ota-onaga xabar yuborish
        $enrollment->loadMissing('user', 'course');
        $student = $enrollment->user;
        if ($student && $student->telegram_chat_id) {
            $courseTitle = htmlspecialchars($enrollment->course ? $enrollment->course->title : 'Noma\'lum kurs');
            $studentName = htmlspecialchars($student->buildNameFromParts() ?: $student->name);
            $text = "✅ <b>Kursga yozilish tasdiqlandi!</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."Hurmatli <b>{$studentName}</b>,\n\n"
                ."<b>Kurs:</b> {$courseTitle}\n"
                ."🎓 Siz kursga muvaffaqiyatli qabul qilindingiz!\n\n"
                ."⏰ Kurs boshlanishini kuting.";
            $telegram = app(\App\Services\TelegramService::class);
            $telegram->sendMessage((int) $student->telegram_chat_id, $text);
            $student->notifyLinkedParents($text);
        }

        return back()
            ->with('success', 'Yozilish tasdiqlandi.')
            ->with('toast_type', 'success');
    }

    public function reject(Request $request, Course $course, CourseEnrollment $enrollment)
    {
        $this->authorizeManageCourse($course);
        abort_unless((int) $enrollment->course_id === (int) $course->id, 404);
        abort_unless($enrollment->isPending(), 422);

        $enrollment->update([
            'status' => CourseEnrollment::STATUS_REJECTED,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // O'quvchiga va ota-onaga xabar yuborish
        $enrollment->loadMissing('user', 'course');
        $student = $enrollment->user;
        if ($student && $student->telegram_chat_id) {
            $courseTitle = htmlspecialchars($enrollment->course ? $enrollment->course->title : 'Noma\'lum kurs');
            $studentName = htmlspecialchars($student->buildNameFromParts() ?: $student->name);
            $text = "❌ <b>Kursga yozilish rad etildi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."Hurmatli <b>{$studentName}</b>,\n\n"
                ."<b>Kurs:</b> {$courseTitle}\n"
                ."😔 Afsuski, sizning arizangiz rad etildi.\n\n"
                ."💡 Boshqa kurslarga yozilishni sinab ko'ring.";
            $telegram = app(\App\Services\TelegramService::class);
            $telegram->sendMessage((int) $student->telegram_chat_id, $text);
            $student->notifyLinkedParents($text);
        }

        return back()
            ->with('success', 'Yozilish rad etildi.')
            ->with('toast_type', 'warning');
    }

    public function destroy(Request $request, Course $course, CourseEnrollment $enrollment)
    {
        $this->authorizeManageCourse($course);
        abort_unless((int) $enrollment->course_id === (int) $course->id, 404);

        $enrollment->delete();

        return back()
            ->with('success', 'Yozilish olib tashlandi.')
            ->with('toast_type', 'warning');
    }

    private function authorizeManageCourse(Course $course): void
    {
        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && ($user->isAdmin() || ($user->isTeacher() && $user->ownsCourse($course))), 403);
    }
}
