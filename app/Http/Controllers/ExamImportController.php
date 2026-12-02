<?php

namespace App\Http\Controllers;

use App\Actions\Exams\CommitExamImportAction;
use App\Http\Requests\Exams\SaveExamImportRequest;
use App\Http\Requests\Exams\UploadExamImportRequest;
use App\Models\Exam;
use App\Models\ExamImport;
use App\Services\ExamImport\ExamImportService;
use App\Traits\AuthorizesExamManagement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fayldan savol importi: yuklash -> tahrirlanadigan preview -> imtihonga saqlash.
 * O'qituvchi (profile.exams.*) va admin (admin.exams.*) oqimlari bitta controllerdan foydalanadi.
 */
class ExamImportController extends Controller
{
    use AuthorizesExamManagement;

    public function __construct(
        private readonly ExamImportService $importService,
        private readonly CommitExamImportAction $commitAction,
    ) {}

    public function create(Request $request, Exam $exam)
    {
        $this->ensureUserOwnsExam($request->user(), $exam);
        if ($redirect = $this->redirectIfNotMigrated($request, $exam)) {
            return $redirect;
        }

        $drafts = $exam->imports()
            ->where('status', ExamImport::STATUS_DRAFT)
            ->latest('id')
            ->limit(5)
            ->get();

        return view($this->view($request, 'upload'), [
            'exam' => $exam->loadCount('questions'),
            'drafts' => $drafts,
            'routes' => $this->routes($request),
            'aiAvailable' => $this->importService->aiAvailable(),
            'visionAvailable' => $this->importService->visionAvailable(),
        ]);
    }

    public function store(UploadExamImportRequest $request, Exam $exam): RedirectResponse
    {
        $this->ensureUserOwnsExam($request->user(), $exam);
        if ($redirect = $this->redirectIfNotMigrated($request, $exam)) {
            return $redirect;
        }

        $import = $this->importService->import(
            $exam,
            $request->user(),
            array_values((array) $request->file('files', [])),
            // Belgilanmagan checkbox yuborilmaydi — demak AI o'chirilgan.
            $request->boolean('use_ai')
        );

        $count = $import->questionCount();
        $routes = $this->routes($request);

        return redirect()
            ->route($routes['show'], [$exam, $import])
            ->with($count > 0 ? 'success' : 'error', $count > 0
                ? "Fayldan {$count} ta savol ajratildi. Tekshiring, to‘g‘ri javoblarni belgilang va saqlang."
                : 'Fayldan savol topilmadi. Ogohlantirishlarni o‘qing yoki boshqa fayl yuklang.');
    }

    public function show(Request $request, Exam $exam, ExamImport $import)
    {
        $this->authorizeImport($request, $exam, $import);

        if (! $import->isDraft()) {
            return redirect()->route($this->routes($request)['questions'], $exam)
                ->with('success', 'Bu import allaqachon imtihonga saqlangan.');
        }

        $exam->loadCount('questions');

        return view($this->view($request, 'preview'), [
            'exam' => $exam,
            'import' => $import,
            'routes' => $this->routes($request),
            'existingStats' => $exam->questions_count > 0 ? $exam->variantStats() : [],
            'hasResults' => $exam->results()->exists(),
        ]);
    }

    public function update(SaveExamImportRequest $request, Exam $exam, ExamImport $import): RedirectResponse
    {
        $this->authorizeImport($request, $exam, $import);
        $routes = $this->routes($request);

        if (! $import->isDraft()) {
            return redirect()->route($routes['questions'], $exam);
        }

        // Tahrirlar avval qoralamaga yoziladi — tekshiruvdan o'tmasa ham yo'qolmaydi.
        $this->commitAction->applyEdits(
            $import,
            $request->validated(),
            array_filter((array) $request->file('question_images', []))
        );

        if ($request->input('action') === 'draft') {
            return back()->with('success', 'Qoralama saqlandi.');
        }

        try {
            $result = $this->commitAction->commit($import, $exam, [
                'mode' => $request->input('mode', 'append'),
                'update_plan' => $request->boolean('update_plan'),
                'passing_points' => $request->input('passing_points'),
                'shuffle_questions' => $request->boolean('shuffle_questions'),
                'shuffle_options' => $request->boolean('shuffle_options'),
            ]);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput($request->only(['mode', 'update_plan', 'passing_points', 'shuffle_questions', 'shuffle_options']));
        }

        $exam->refresh();
        $message = "{$result['created']} ta savol imtihonga qo‘shildi".($result['variants'] > 1 ? " ({$result['variants']} ta variant)" : '').'.';
        $message .= $exam->is_active ? ' Imtihon faol.' : ' Imtihon hali faol emas: savollar soni va ballarni tekshiring.';

        return redirect()->route($routes['questions'], $exam)->with('success', $message);
    }

    public function destroy(Request $request, Exam $exam, ExamImport $import): RedirectResponse
    {
        $this->authorizeImport($request, $exam, $import);

        $this->importService->deleteDraftFiles($import);
        $import->delete();

        return redirect()->route($this->routes($request)['create'], $exam)->with('success', 'Import qoralamasi o‘chirildi.');
    }

    /**
     * Qoralamadagi savol rasmini ko'rsatish (yopiq diskdan, faqat egasiga).
     */
    public function image(Request $request, Exam $exam, ExamImport $import, string $key): Response
    {
        $this->authorizeImport($request, $exam, $import);

        $path = null;
        foreach ($import->variants() as $variant) {
            foreach ($variant['questions'] as $question) {
                if ($question['key'] === $key) {
                    $path = $question['image'] ?? null;
                }
            }
        }

        $disk = Storage::disk(ExamImportService::IMAGE_DISK);
        abort_if($path === null || ! str_starts_with($path, ExamImportService::draftDirectory($import).'/') || ! $disk->exists($path), 404);

        $absolute = $disk->path($path);
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($absolute);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true), 404);

        return response()->file($absolute, [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, max-age=600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Kod yangilangan, lekin migratsiya ishga tushmagan serverda 500 o'rniga tushunarli xabar.
     */
    private function redirectIfNotMigrated(Request $request, Exam $exam): ?RedirectResponse
    {
        if (Schema::hasTable('exam_imports') && Exam::variantSchemaReady()) {
            return null;
        }

        return redirect()->route($this->routes($request)['questions'], $exam)
            ->with('error', 'Fayldan import uchun bazani yangilash kerak: Admin panel → Sozlamalar → «Migratsiyalarni ishga tushirish».');
    }

    private function authorizeImport(Request $request, Exam $exam, ExamImport $import): void
    {
        $this->ensureUserOwnsExam($request->user(), $exam);
        abort_unless((int) $import->exam_id === (int) $exam->id, 404);
    }

    private function isAdminRoute(Request $request): bool
    {
        return str_starts_with((string) $request->route()?->getName(), 'admin.');
    }

    private function view(Request $request, string $name): string
    {
        return ($this->isAdminRoute($request) ? 'admin.exams.import.' : 'profile.exams.import.').$name;
    }

    /**
     * @return array<string, string>
     */
    private function routes(Request $request): array
    {
        $prefix = $this->isAdminRoute($request) ? 'admin.exams.' : 'profile.exams.';

        return [
            'create' => $prefix.'import.create',
            'store' => $prefix.'import.store',
            'show' => $prefix.'import.show',
            'update' => $prefix.'import.update',
            'destroy' => $prefix.'import.destroy',
            'image' => $prefix.'import.image',
            'questions' => $prefix.'questions.index',
            'exams' => $prefix.'index',
        ];
    }
}
