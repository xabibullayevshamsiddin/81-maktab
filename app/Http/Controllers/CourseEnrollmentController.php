<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseEnrollmentController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $this->ensureEnrollable($course);

        $user = $request->user();
        if ($user->isParentOnly()) {
            return redirect()
                ->route('courses')
                ->with('error', 'Ota-ona akkaunti bilan kursga yozilish mumkin emas.')
                ->with('toast_type', 'warning');
        }

        $profilePhone = uz_phone_format((string) ($user->phone ?? ''));
        $profileGrade = normalize_school_grade((string) ($user->grade ?? ''));

        if (! $profilePhone) {
            return redirect()
                ->route('courses')
                ->with('error', 'Kursga yozilish uchun profilingizda telefon raqami bo‘lishi kerak.')
                ->with('toast_type', 'warning');
        }

        if (! $profileGrade) {
            return redirect()
                ->route('courses')
                ->with('error', 'Kursga yozilish uchun profilingizda sinf ma’lumoti bo‘lishi kerak.')
                ->with('toast_type', 'warning');
        }

        $validated = $request->validate([
            'subject_level' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $userId = (int) $user->id;

        if ((int) $course->created_by === $userId) {
            return redirect()
                ->route('courses')
                ->with('error', 'O‘z yaratgan kursingizga yozila olmaysiz.')
                ->with('toast_type', 'warning');
        }

        $existing = CourseEnrollment::query()
            ->where('course_id', $course->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            if ($existing->isApproved()) {
                return redirect()
                    ->route('courses')
                    ->with('error', 'Siz bu kursga allaqachon qabul qilingansiz.')
                    ->with('toast_type', 'warning');
            }

            if ($existing->isPending()) {
                return redirect()
                    ->route('courses')
                    ->with('error', 'Sizning arizangiz hali ko‘rib chiqilmoqda. Tasdiqlanishini kuting.')
                    ->with('toast_type', 'warning');
            }

            if ($existing->isRejected()) {
                $existing->update([
                    'status' => CourseEnrollment::STATUS_PENDING,
                    'contact_phone' => $profilePhone,
                    'grade' => $profileGrade,
                    'subject_level' => $validated['subject_level'],
                    'note' => $validated['note'] ?? null,
                    'reviewed_at' => null,
                    'reviewed_by' => null,
                ]);

                $this->notifyCourseCreator($course, $existing, $user->name);

                return redirect()
                    ->route('courses')
                    ->with('success', 'Yangi ariza yuborildi. Kurs muallifi tez orada bog‘lanadi.')
                    ->with('toast_type', 'success');
            }
        }

        $enrollment = CourseEnrollment::query()->create([
            'course_id' => $course->id,
            'user_id' => $userId,
            'status' => CourseEnrollment::STATUS_PENDING,
            'contact_phone' => $profilePhone,
            'grade' => $profileGrade,
            'subject_level' => $validated['subject_level'],
            'note' => $validated['note'] ?? null,
        ]);

        $this->notifyCourseCreator($course, $enrollment, $user->name);

        return redirect()
            ->route('courses')
            ->with('success', 'Arizangiz qabul qilindi. Tasdiqlangach siz bilan bog‘lanamiz.')
            ->with('toast_type', 'success');
    }

    public function destroy(Request $request, Course $course)
    {
        $enrollment = CourseEnrollment::query()
            ->where('course_id', $course->id)
            ->where('user_id', (int) $request->user()->id)
            ->first();

        if (! $enrollment) {
            return redirect()
                ->route('courses')
                ->with('error', 'Yozilish topilmadi.')
                ->with('toast_type', 'error');
        }

        // Avval yozilishni o'chiramiz, keyin xabar yuboramiz —
        // aks holda xabardagi "yozilganlar" soni bekor qilgan o'quvchini ham sanaydi.
        $enrollment->delete();

        $this->notifyCreatorEnrollmentCancelled($course, $request->user()->name);

        return redirect()
            ->route('courses')
            ->with('success', 'Yozilish bekor qilindi.')
            ->with('toast_type', 'warning');
    }

    private function notifyCourseCreator(Course $course, CourseEnrollment $enrollment, string $applicantName): void
    {
        $course->loadMissing('creator');
        $creator = $course->creator;

        // Telegram xabar yuborish
        if ($creator && $creator->telegram_chat_id) {
            $telegram = app(\App\Services\TelegramService::class);
            
            $message = "📝 <b>Yangi kursga yozilish arizasi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."📚 <b>Kurs:</b> ".htmlspecialchars($course->title)."\n"
                ."👤 <b>O'quvchi:</b> ".htmlspecialchars($applicantName)."\n"
                ."📞 <b>Telefon:</b> ".htmlspecialchars($enrollment->contact_phone)."\n"
                ."🏫 <b>Sinf:</b> ".htmlspecialchars($enrollment->grade)."\n"
                ."📊 <b>Fan darajasi:</b> ".htmlspecialchars($enrollment->subject_level)."\n";
            
            if (!empty($enrollment->note)) {
                $message .= "💬 <b>Izoh:</b> ".htmlspecialchars($enrollment->note)."\n";
            }
            
            $message .= "\n━━━━━━━━━━━━━━━━━━━━\n";
            $message .= $this->enrollmentSummaryLine($course);
            $message .= "\nArizani ko'rib chiqasizmi?";

            $telegram->sendInlineConfirm(
                (int) $creator->telegram_chat_id,
                $message,
                'approve_enrollment:'.$enrollment->id,
                'reject_enrollment:'.$enrollment->id
            );
        }

        // Email limitini tejash: kursga yozilish arizalari faqat Telegram va ustoz paneli orqali boradi
        // (email faqat shoshilinch xavfsizlik ogohlantirishlari va tasdiqlash kodlari uchun ishlatiladi).
    }

    private function ensureEnrollable(Course $course): void
    {
        $course->loadMissing('teacher');

        abort_unless($course->status === Course::STATUS_PUBLISHED, 404);
        abort_unless(! $course->teacher_id || ($course->teacher && $course->teacher->is_active), 404);
    }

    /**
     * O'quvchi yozilishni bekor qilganda kurs egasiga xabar.
     */
    private function notifyCreatorEnrollmentCancelled(Course $course, string $studentName): void
    {
        $course->loadMissing('creator');
        $creator = $course->creator;

        if (! $creator || ! $creator->telegram_chat_id) {
            return;
        }

        $telegram = app(\App\Services\TelegramService::class);

        $message = "🚫 <b>Yozilish bekor qilindi</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."📚 <b>Kurs:</b> ".htmlspecialchars($course->title)."\n"
            ."👤 <b>O'quvchi:</b> ".htmlspecialchars($studentName)."\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= $this->enrollmentSummaryLine($course);

        $telegram->sendMessage((int) $creator->telegram_chat_id, $message);
    }

    /**
     * Telegram xabari uchun yozilganlar va bo'sh joylar haqida qator.
     * Yozilganlar = kutilayotgan + tasdiqlangan arizalar (bekor qilinganlar sanalmaydi).
     */
    private function enrollmentSummaryLine(Course $course): string
    {
        $total = $course->totalEnrollmentCount();
        $limit = (int) ($course->max_enrollments ?? 0);

        if ($limit > 0) {
            $left = max(0, $limit - $total);

            return "👥 <b>Yozilganlar:</b> {$total} / {$limit} ta\n"
                ."🪑 <b>Bo'sh joy:</b> {$left} ta\n";
        }

        return "👥 <b>Jami yozilganlar:</b> {$total} ta\n";
    }
}
