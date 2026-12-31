<?php

namespace App\Http\Controllers;

use App\Helpers\StorageHelper;
use App\Http\Requests\RequestCourseOpenAccessRequest;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\User;
use App\Services\CourseTelegramAnnouncer;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherCourseController extends Controller
{
    public function create()
    {
        $user = $this->authorizeCreator();
        $isAdmin = $user->isAdmin();

        // Kurs ochish ruxsati holati shu sahifada ko'rsatiladi — profilga yubormaymiz.
        $courseOpenState = 'approved';
        if (! $isAdmin) {
            if ($user->hasReachedCourseOpenLimit()) {
                $courseOpenState = 'limit';
            } elseif (! $user->hasCourseOpenApproval()) {
                $courseOpenState = $user->hasPendingCourseOpenRequest() ? 'pending' : 'request';
            }
        }

        $teachers = collect();
        $selectedTeacher = null;
        $courseOwner = $user;
        if ($isAdmin) {
            $teachers = Teacher::query()
                ->where('is_active', true)
                ->orderBy('full_name')
                ->get();
        }

        return view('courses.create', compact('teachers', 'isAdmin', 'selectedTeacher', 'courseOwner', 'courseOpenState'));
    }

    public function store(Request $request)
    {
        $user = $this->authorizeCreator();

        if ($redirect = $this->teacherCourseBlockResponse($user)) {
            return $redirect;
        }

        $isAdmin = $user->isAdmin();
        $validated = $request->validate([
            'teacher_id' => [$isAdmin ? 'required' : 'nullable', 'integer', 'exists:teachers,id'],
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:100', 'regex:/\d/'],
            'price_en' => ['nullable', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:120'],
            'duration_en' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'description_en' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'max_enrollments' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'title.required' => 'Kurs sarlavhasini yozing.',
            'title.max' => 'Sarlavha 255 belgidan oshmasligi kerak.',
            'description.required' => 'Kurs haqida qisqacha yozing.',
            'duration.required' => 'Kurs davomiyligini yozing (masalan: 3 oy).',
            'start_date.required' => 'Kurs qachon boshlanishini kiriting.',
            'start_date.date' => 'Boshlanish sanasi noto‘g‘ri formatda.',
            'teacher_id.required' => 'Ustozni tanlang.',
            'teacher_id.exists' => 'Tanlangan ustoz mavjud emas.',
            'max_enrollments.integer' => 'Limit raqam bo‘lishi kerak.',
            'image.image' => 'Fayl rasm bo‘lishi kerak.',
            'image.max' => 'Rasm hajmi 5 MB dan oshmasligi kerak.',
            'image.mimes' => 'Rasm JPG, PNG yoki WebP formatida bo‘lishi kerak.',
            'price.regex' => "Narxda kamida bitta raqam bo'lishi kerak (bepul kurs uchun 0 yozing, masalan: 450 000 so'm).",
        ]);

        $teacherId = null;
        if ($isAdmin) {
            $teacher = Teacher::query()->findOrFail((int) $validated['teacher_id']);
            abort_unless($teacher->is_active, 422, "Nofaol ustozga kurs biriktirib bo'lmaydi.");
            $teacherId = (int) $teacher->id;
        }

        $payload = [
            'teacher_id' => $teacherId,
            'created_by' => (int) $user->id,
            'title' => $validated['title'],
            'title_en' => $validated['title_en'] ?? null,
            'price' => $this->normalizePrice($validated['price'] ?? null),
            'price_en' => $this->normalizePrice($validated['price_en'] ?? null),
            'duration' => $validated['duration'] ?? null,
            'duration_en' => $validated['duration_en'] ?? null,
            'description' => $validated['description'],
            'description_en' => $validated['description_en'] ?? null,
            'start_date' => $validated['start_date'],
            'max_enrollments' => !empty($validated['max_enrollments']) ? (int) $validated['max_enrollments'] : null,
            'status' => Course::STATUS_PUBLISHED,
        ];

        if ($request->hasFile('image')) {
            StorageHelper::ensureStoragePath('courses');
            $payload['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'courses');
        } else {
            // Rasm yuklanmasa, null qoldiramiz — coverImageUrl() SVG placeholder qaytaradi
            $payload['image'] = null;
        }

        $course = Course::create($payload);
        $this->resetTeacherCourseOpenFlagsAfterCreate($user, $isAdmin);
        forget_public_course_caches();

        // Yangi kurs haqida Telegram ulangan barcha foydalanuvchilarga xabar yuborish
        app(CourseTelegramAnnouncer::class)->announce($course);

        return redirect()
            ->route('courses')
            ->with('success', 'Kurs yaratildi va saytda chiqdi.')
            ->with('toast_type', 'success');
    }

    public function requestAccess(RequestCourseOpenAccessRequest $request)
    {
        abort_unless(auth()->check(), 403);

        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && $user->isTeacher(), 403);

        if ($user->hasReachedCourseOpenLimit()) {
            $message = $user->isDonor()
                ? "Donor imtiyozlaringiz bilan jami {$user->donorCourseLimit()} ta kurs ochdingiz."
                : "Bitta o'qituvchi akkaunti faqat bitta kurs ocha oladi.";

            return $this->courseOpenRequestResponse($request, false, $message, 'warning');
        }

        if ($user->hasCourseOpenApproval()) {
            $message = 'Admin sizga ruxsat bergan, endi kursni ochishingiz mumkin.';

            return $this->courseOpenRequestResponse($request, true, $message, 'success', route('teacher.courses.create'));
        }

        if ($user->hasPendingCourseOpenRequest()) {
            $message = "Kurs ochish so'rovingiz allaqachon yuborilgan. Admin javobini kuting.";

            return $this->courseOpenRequestResponse($request, false, $message, 'warning');
        }

        $validated = $request->validated();
        $reason = trim((string) ($validated['reason'] ?? ''));

        $user->update([
            'course_open_request_pending' => true,
            'course_open_requested_at' => now(),
            'course_open_request_reason' => $reason,
            'course_open_approved' => false,
            'course_open_approved_at' => null,
        ]);

        // Adminlarga Telegram xabar yuborish
        $this->notifyAdminsCourseOpenRequest($user, $reason);

        $message = "Kurs ochish uchun ruxsat so'rovi adminga yuborildi.";

        return $this->courseOpenRequestResponse($request, true, $message, 'success');
    }

    /**
     * So'rov natijasi: AJAX uchun JSON, oddiy forma uchun o'sha sahifaga qaytish.
     */
    private function courseOpenRequestResponse(Request $request, bool $ok, string $message, string $toastType, ?string $redirectTo = null)
    {
        if ($request->expectsJson()) {
            $payload = ['ok' => $ok, 'message' => $message, 'toast_type' => $toastType];

            if ($redirectTo !== null) {
                $payload['redirect'] = $redirectTo;
            }

            return response()->json($payload);
        }

        if ($redirectTo !== null) {
            return redirect()->to($redirectTo)->with('success', $message)->with('toast_type', $toastType);
        }

        return back()->with($ok ? 'success' : 'error', $message)->with('toast_type', $toastType);
    }

    public function edit(Course $course)
    {
        $user = $this->authorizeCreator();
        $this->ensureCanManageCourse($user, $course);

        $course->loadMissing(['teacher', 'creator']);

        if (request()->routeIs('admin.courses.edit')) {
            $isAdmin = true;
            $teachers = Teacher::query()
                ->where('is_active', true)
                ->orderBy('full_name')
                ->get();

            return view('admin.courses.edit', compact('course', 'teachers', 'isAdmin'));
        }

        $selectedTeacher = $course->teacher;
        $isAdmin = false;
        $teachers = collect();

        return view('courses.edit', compact('course', 'selectedTeacher', 'isAdmin', 'teachers'));
    }

    public function update(Request $request, Course $course)
    {
        $user = $this->authorizeCreator();
        $this->ensureCanManageCourse($user, $course);

        $isAdmin = $user->isAdmin();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:100', 'regex:/\d/'],
            'price_en' => ['nullable', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:120'],
            'duration_en' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'description_en' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'max_enrollments' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'title.required' => 'Kurs sarlavhasini yozing.',
            'title.max' => 'Sarlavha 255 belgidan oshmasligi kerak.',
            'description.required' => 'Kurs haqida qisqacha yozing.',
            'duration.required' => 'Kurs davomiyligini yozing (masalan: 3 oy).',
            'start_date.required' => 'Kurs qachon boshlanishini kiriting.',
            'start_date.date' => 'Boshlanish sanasi noto‘g‘ri formatda.',
            'max_enrollments.integer' => 'Limit raqam bo‘lishi kerak.',
            'image.image' => 'Fayl rasm bo‘lishi kerak.',
            'image.max' => 'Rasm hajmi 5 MB dan oshmasligi kerak.',
            'image.mimes' => 'Rasm JPG, PNG yoki WebP formatida bo‘lishi kerak.',
            'price.regex' => "Narxda kamida bitta raqam bo'lishi kerak (bepul kurs uchun 0 yozing, masalan: 450 000 so'm).",
        ]);

        if ($isAdmin) {
            $request->validate(['teacher_id' => ['nullable', 'integer', 'exists:teachers,id']]);
            $teacherId = $request->has('teacher_id') ? ($request->integer('teacher_id') ?: null) : ((int) $course->teacher_id ?: null);
        } else {
            $teacherId = (int) $course->teacher_id ?: null;
        }

        if ($teacherId !== null) {
            $teacher = Teacher::query()->findOrFail($teacherId);
            abort_unless($teacher->is_active, 422, "Nofaol ustozga kurs biriktirib bo'lmaydi.");
        }

        $payload = [
            'teacher_id' => $teacherId,
            'title' => $validated['title'],
            'title_en' => $validated['title_en'] ?? null,
            'price' => $this->normalizePrice($validated['price'] ?? null),
            'price_en' => $this->normalizePrice($validated['price_en'] ?? null),
            'duration' => $validated['duration'] ?? null,
            'duration_en' => $validated['duration_en'] ?? null,
            'description' => $validated['description'],
            'description_en' => $validated['description_en'] ?? null,
            'start_date' => $validated['start_date'],
            'max_enrollments' => !empty($validated['max_enrollments']) ? (int) $validated['max_enrollments'] : null,
        ];

        if ($request->hasFile('image')) {
            if (! empty($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            StorageHelper::ensureStoragePath('courses');
            $payload['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'courses');
        }

        $course->update($payload);
        forget_public_course_caches();

        if (request()->routeIs('admin.courses.update')) {
            return redirect()
                ->route('admin.courses.index')
                ->with('success', 'Kurs yangilandi.')
                ->with('toast_type', 'success');
        }

        return redirect()
            ->to(route('profile.show').'#profile-created-courses')
            ->with('success', 'Kurs yangilandi.')
            ->with('toast_type', 'success');
    }

    public function destroy(Request $request, Course $course)
    {
        $user = $this->authorizeCreator();
        $this->ensureCanManageCourse($user, $course);

        if (! empty($course->image)) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();
        forget_public_course_caches();

        if (request()->routeIs('admin.courses.destroy')) {
            return redirect()
                ->route('admin.courses.index')
                ->with('success', "Kurs o'chirildi.")
                ->with('toast_type', 'warning');
        }

        return redirect()
            ->to(route('profile.show').'#profile-created-courses')
            ->with('success', "Kurs o'chirildi.")
            ->with('toast_type', 'warning');
    }

    /**
     * Narx 0 bo'lsa (0, 0 so'm va h.k.) kurs bepul hisoblanadi — narx bo'sh saqlanadi.
     */
    private function normalizePrice(?string $price): string
    {
        $price = trim((string) $price);

        if ($price === '') {
            return '';
        }

        $digits = preg_replace('/\D+/', '', $price);

        if ($digits !== '' && (int) $digits === 0) {
            return '';
        }

        return $price;
    }

    private function authorizeCreator(): User
    {
        abort_unless(auth()->check(), 403);

        /** @var User|null $user */
        $user = auth()->user();
        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403);

        return $user;
    }

    private function ensureCanManageCourse(User $user, Course $course): void
    {
        if ($user->isAdmin()) {
            return;
        }

        abort_unless($user->isTeacher() && (int) $course->created_by === (int) $user->id, 403);
    }

    private function teacherCourseBlockResponse(User $user): ?RedirectResponse
    {
        if ($user->isAdmin()) {
            return null;
        }

        if ($user->hasReachedCourseOpenLimit()) {
            return redirect()
                ->route('teacher.courses.create')
                ->with('error', $user->isDonor()
                    ? "Donor imtiyozlaringiz bilan jami {$user->donorCourseLimit()} ta kurs ochdingiz."
                    : "O'qituvchi akkaunti faqat bitta kurs yaratishi mumkin.")
                ->with('toast_type', 'warning');
        }

        if (! $user->hasCourseOpenApproval()) {
            if ($user->hasPendingCourseOpenRequest()) {
                return redirect()
                    ->route('teacher.courses.create')
                    ->with('error', 'Kurs ochish uchun admin ruxsatini kuting.')
                    ->with('toast_type', 'warning');
            }

            return redirect()
                ->route('teacher.courses.create')
                ->with('error', "Kurs ochish uchun avval admin ruxsatini so'rang.")
                ->with('toast_type', 'warning');
        }

        return null;
    }

    private function resetTeacherCourseOpenFlagsAfterCreate(User $user, bool $isAdmin): void
    {
        if ($isAdmin) {
            return;
        }

        $user->update([
            'course_open_approved' => false,
            'course_open_request_pending' => false,
        ]);
    }

    private function notifyAdminsCourseOpenRequest(User $teacher, string $reason): void
    {
        $telegram = app(\App\Services\TelegramService::class);
        $admins = \App\Models\User::query()->where('is_active', true)->get();

        foreach ($admins as $admin) {
            if (! $admin->telegram_chat_id || ! $admin->isAdmin()) {
                continue;
            }

            $message = "📚 <b>Kurs ochish so'rovi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."👨‍🏫 <b>O'qituvchi:</b> ".htmlspecialchars($teacher->name)."\n"
                ."📧 <b>Email:</b> ".htmlspecialchars($teacher->email)."\n"
                ."📞 <b>Telefon:</b> ".htmlspecialchars($teacher->phone ?? 'Ko\'rsatilmagan')."\n";

            if ($reason !== '') {
                $message .= "💼 <b>Sabab:</b> ".htmlspecialchars($reason)."\n";
            }

            $message .= "\n━━━━━━━━━━━━━━━━━━━━\n"
                ."Ruxsat berasizmi?";

            $telegram->sendInlineConfirm(
                (int) $admin->telegram_chat_id,
                $message,
                'approve_course_open:'.$teacher->id,
                'reject_course_open:'.$teacher->id
            );
        }
    }
}
