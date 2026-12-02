<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminQuestionController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index(Request $request, Exam $exam)
    {
        $q = trim((string) $request->query('q', ''));

        $questionsQuery = $exam->questions()
            ->with('options')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($q !== '') {
            $questionsQuery->where('body', 'like', '%'.$q.'%');
        }

        $questions = $questionsQuery->paginate(10)->appends(request()->query());
        // Variantli imtihonda har bir o'quvchi bitta variantni ko'radi: holat variant bo'yicha hisoblanadi.
        $variantStats = $exam->variantStats();
        $totalQuestionCount = (int) min(array_column($variantStats, 'count'));
        $pointsSum = $exam->sumQuestionPoints();

        return view('admin.exams.questions.index', compact('exam', 'questions', 'pointsSum', 'totalQuestionCount', 'variantStats'));
    }

    public function create(Exam $exam)
    {
        if ($exam->isQuestionQuotaFilled()) {
            return redirect()
                ->route('admin.exams.questions.index', $exam)
                ->with('error', "Reja bo'yicha savollar soni to'ldi. Yangi savol qo'shish uchun imtihonni tahrirlab «Savollar soni»ni oshiring.");
        }

        return view('admin.exams.questions.create', compact('exam'));
    }

    public function store(Request $request, Exam $exam)
    {
        if ($exam->isQuestionQuotaFilled()) {
            return redirect()
                ->route('admin.exams.questions.index', $exam)
                ->with('error', "Reja bo'yicha savollar soni allaqachon to'ldi.");
        }

        $validated = $this->validateQuestion($request);
        $variant = isset($validated['variant']) ? (int) $validated['variant'] : null;
        $this->assertVariantHasRoom($exam, $variant);
        $this->assertQuestionPointsWithinBudget($exam, (int) $validated['points'], null, $variant);

        $uploadedImagePath = null;
        $isTextType = $validated['question_type'] === Question::TYPE_TEXT;

        try {
            if ($request->hasFile('question_image')) {
                $uploadedImagePath = $this->imageService->uploadAndOptimize(
                    $request->file('question_image'),
                    'exam-questions',
                    1600,
                    1200
                );
            }

            DB::transaction(function () use ($exam, $validated, $uploadedImagePath, $isTextType, $variant): void {
                $question = Question::query()->create([
                    'exam_id' => $exam->id,
                    'variant' => $variant,
                    'body' => sanitize_exam_rich_text($validated['body']),
                    'image_path' => $uploadedImagePath,
                    'sort_order' => $this->nextSortOrder($exam),
                    'points' => (int) $validated['points'],
                    'question_type' => $validated['question_type'],
                    'model_answer' => $isTextType ? sanitize_exam_rich_text($validated['model_answer'] ?? '') : null,
                ]);

                if (! $isTextType) {
                    foreach (['A', 'B', 'C', 'D'] as $label) {
                        Option::query()->create([
                            'question_id' => $question->id,
                            'label' => $label,
                            'body' => sanitize_exam_rich_text($validated['options'][$label]),
                            'is_correct' => $validated['correct_label'] === $label,
                        ]);
                    }
                }
            });
        } catch (\Throwable $exception) {
            if ($uploadedImagePath) {
                $this->imageService->deleteImage($uploadedImagePath);
            }

            throw $exception;
        }

        $exam->syncActiveFromQuestions();
        forget_public_exam_caches();

        return redirect()->route('admin.exams.questions.index', $exam)
            ->with('success', "Savol qo'shildi.");
    }

    public function edit(Exam $exam, Question $question)
    {
        abort_unless((int) $question->exam_id === (int) $exam->id, 404);
        $question->load('options');

        return view('admin.exams.questions.edit', compact('exam', 'question'));
    }

    public function update(Request $request, Exam $exam, Question $question)
    {
        abort_unless((int) $question->exam_id === (int) $exam->id, 404);
        $validated = $this->validateQuestion($request);
        $variant = isset($validated['variant']) ? (int) $validated['variant'] : null;
        $this->assertQuestionPointsWithinBudget($exam, (int) $validated['points'], $question->id, $variant);

        $oldImagePath = $question->image_path;
        $nextImagePath = $oldImagePath;
        $uploadedImagePath = null;

        try {
            if ($request->hasFile('question_image')) {
                $uploadedImagePath = $this->imageService->uploadAndOptimize(
                    $request->file('question_image'),
                    'exam-questions',
                    1600,
                    1200
                );
                $nextImagePath = $uploadedImagePath;
            } elseif ($request->boolean('remove_question_image')) {
                $nextImagePath = null;
            }

            $isTextType = $validated['question_type'] === Question::TYPE_TEXT;

            DB::transaction(function () use ($question, $validated, $nextImagePath, $isTextType, $variant): void {
                $question->update([
                    'variant' => $variant,
                    'body' => sanitize_exam_rich_text($validated['body']),
                    'image_path' => $nextImagePath,
                    'points' => (int) $validated['points'],
                    'question_type' => $validated['question_type'],
                    'model_answer' => $isTextType ? sanitize_exam_rich_text($validated['model_answer'] ?? '') : null,
                ]);

                if ($isTextType) {
                    $question->options()->delete();
                } else {
                    $this->syncOptions($question, $validated);
                }
            });
        } catch (\Throwable $exception) {
            if ($uploadedImagePath) {
                $this->imageService->deleteImage($uploadedImagePath);
            }

            throw $exception;
        }

        if ($oldImagePath && $oldImagePath !== $nextImagePath) {
            $this->imageService->deleteImage($oldImagePath);
        }

        $exam->syncActiveFromQuestions();
        forget_public_exam_caches();

        return redirect()->route('admin.exams.questions.index', $exam)
            ->with('success', 'Savol yangilandi.');
    }

    public function destroy(Exam $exam, Question $question)
    {
        abort_unless((int) $question->exam_id === (int) $exam->id, 404);
        $imagePath = $question->image_path;
        $question->delete();

        if ($imagePath) {
            $this->imageService->deleteImage($imagePath);
        }

        $exam->syncActiveFromQuestions();
        forget_public_exam_caches();

        return back()->with('success', "Savol o'chirildi.");
    }

    private function validateQuestion(Request $request): array
    {
        $isTextType = $request->input('question_type') === Question::TYPE_TEXT;

        $rules = [
            'question_type' => ['required', Rule::in([Question::TYPE_MCQ, Question::TYPE_TEXT])],
            'body' => ['required', 'string', 'max:12000'],
            'question_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_question_image' => ['nullable', 'boolean'],
            'points' => ['required', 'integer', 'min:1', 'max:1000'],
            'variant' => ['nullable', 'integer', 'min:1', 'max:99'],
        ];

        if ($isTextType) {
            $rules['model_answer'] = ['nullable', 'string', 'max:12000'];
        } else {
            $rules['correct_label'] = ['required', 'in:A,B,C,D,E,F'];
            $rules['options.A'] = ['required', 'string', 'max:4000'];
            $rules['options.B'] = ['required', 'string', 'max:4000'];
            $rules['options.C'] = ['required', 'string', 'max:4000'];
            $rules['options.D'] = ['required', 'string', 'max:4000'];
            // Fayldan import qilingan savollarda E/F javoblar bo'lishi mumkin.
            $rules['options.E'] = ['nullable', 'string', 'max:4000'];
            $rules['options.F'] = ['nullable', 'string', 'max:4000'];
        }

        return $request->validate($rules);
    }

    /**
     * A–D majburiy, E/F (importdan) ixtiyoriy: bo'sh qolsa o'chiriladi. To'g'ri javob har doim bitta.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncOptions(Question $question, array $validated): void
    {
        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
        foreach ($labels as $label) {
            $body = trim((string) ($validated['options'][$label] ?? ''));
            if ($body === '' && in_array($label, ['E', 'F'], true)) {
                $question->options()->where('label', $label)->delete();

                continue;
            }
            $question->options()->updateOrCreate(
                ['label' => $label],
                [
                    'body' => sanitize_exam_rich_text($body),
                    'is_correct' => $validated['correct_label'] === $label,
                ]
            );
        }

        if (! $question->options()->where('is_correct', true)->exists()) {
            throw ValidationException::withMessages(['correct_label' => 'To‘g‘ri javob bo‘sh bo‘lmagan variantlardan biri bo‘lishi kerak.']);
        }
    }

    private function assertVariantHasRoom(Exam $exam, ?int $variant): void
    {
        if ($exam->canAddQuestionTo($variant)) {
            return;
        }

        throw ValidationException::withMessages([
            'variant' => $variant === null
                ? "Reja bo'yicha savollar soni to'lgan variant bor — umumiy savol qo'shib bo'lmaydi."
                : "{$variant}-variantda savollar soni rejadagidek to'lgan.",
        ]);
    }

    private function nextSortOrder(Exam $exam): int
    {
        return (int) $exam->questions()->max('sort_order') + 1;
    }

    private function assertQuestionPointsWithinBudget(Exam $exam, int $questionPoints, ?int $exceptQuestionId, ?int $variant = null): void
    {
        // Variantli imtihonda har bir variant alohida tekshiriladi (umumiy savol — barcha variantlarga).
        $overflow = $exam->questionPointsOverflow($questionPoints, $variant, $exceptQuestionId);
        if ($overflow === null) {
            return;
        }

        $total = (int) $exam->total_points;
        $where = $overflow['variant'] !== null ? $overflow['variant'].'-variantda ' : '';

        throw ValidationException::withMessages([
            'points' => "{$where}savollar ballari yig‘indisi imtihon umumiy balidan ({$total}) {$overflow['over']} ball oshib ketdi. Shu savol bilan yig‘indi: {$overflow['sum']}.",
        ]);
    }
}
