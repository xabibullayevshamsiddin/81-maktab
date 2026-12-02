<?php

namespace App\Actions\Exams;

use App\Models\Exam;
use App\Models\ExamImport;
use App\Models\Option;
use App\Models\Question;
use App\Services\ExamImport\DraftBuilder;
use App\Services\ExamImport\ExamImportService;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Import preview'dagi tahrirlarni qoralamaga yozadi va tasdiqlanganda savollarni imtihonga joylaydi.
 */
class CommitExamImportAction
{
    private const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

    public function __construct(
        private readonly ImageService $imageService,
        private readonly ExamImportService $importService,
    ) {}

    /**
     * Formadagi tahrirlarni qoralama payload'iga qo'llaydi (saqlash muvaffaqiyatsiz bo'lsa ham yo'qolmasin).
     *
     * @param  array<string, mixed>  $input
     * @param  array<string, UploadedFile>  $images
     */
    public function applyEdits(ExamImport $import, array $input, array $images = []): void
    {
        $payload = $import->payload;
        $questionsInput = (array) ($input['questions'] ?? []);
        $variantsInput = (array) ($input['variants'] ?? []);

        foreach ($payload['variants'] as $v => &$variant) {
            if (array_key_exists($v, $variantsInput)) {
                $number = $variantsInput[$v]['number'] ?? null;
                $variant['number'] = $number === null || $number === '' ? null : max(1, min(99, (int) $number));
            }

            foreach ($variant['questions'] as &$question) {
                $edit = $questionsInput[$question['key']] ?? null;
                if (! is_array($edit)) {
                    continue;
                }

                $question['include'] = (bool) ($edit['include'] ?? false);
                $question['type'] = ($edit['type'] ?? $question['type']) === Question::TYPE_TEXT ? Question::TYPE_TEXT : Question::TYPE_MCQ;
                $question['body'] = DraftBuilder::sanitize((string) ($edit['body'] ?? $question['body']));
                $question['points'] = max(1, min(1000, (int) ($edit['points'] ?? $question['points'])));
                $question['model_answer'] = isset($edit['model_answer']) ? DraftBuilder::sanitize((string) $edit['model_answer']) : ($question['model_answer'] ?? null);

                $options = [];
                foreach (self::LETTERS as $letter) {
                    if (! array_key_exists($letter, (array) ($edit['options'] ?? []))) {
                        continue;
                    }
                    $body = DraftBuilder::sanitize((string) $edit['options'][$letter]);
                    if (trim(strip_tags($body)) !== '' || str_contains($body, '<table')) {
                        $options[] = $body;
                    }
                }
                if (array_key_exists('options', $edit)) {
                    // Bo'sh qolganlari olib tashlanadi, harflar qayta tartiblanadi.
                    $originalLabels = array_keys(array_filter((array) $edit['options'], static fn ($b) => trim(strip_tags((string) $b)) !== ''));
                    $question['options'] = [];
                    foreach ($options as $i => $body) {
                        $question['options'][] = ['label' => self::LETTERS[$i], 'body' => $body];
                    }
                    $correct = $edit['correct'] ?? null;
                    $position = is_string($correct) ? array_search($correct, $originalLabels, true) : false;
                    $question['correct_label'] = $position === false ? null : self::LETTERS[$position];
                }

                if (! empty($edit['remove_image'])) {
                    $this->deleteDraftImage($import, $question['image'] ?? null);
                    $question['image'] = null;
                }

                if (isset($images[$question['key']]) && $images[$question['key']] instanceof UploadedFile) {
                    $file = $images[$question['key']];
                    $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
                    $path = $file->storeAs(ExamImportService::draftDirectory($import), 'upload-'.$question['key'].'-'.substr(sha1((string) microtime(true)), 0, 8).'.'.$ext, ExamImportService::IMAGE_DISK);
                    if (is_string($path)) {
                        $this->deleteDraftImage($import, $question['image'] ?? null);
                        $question['image'] = $path;
                    }
                }
            }
            unset($question);
        }
        unset($variant);

        $import->payload = $payload;
        $import->save();
    }

    /**
     * Imtihonga joylash. Xatoliklar ValidationException sifatida qaytadi.
     *
     * @param  array<string, mixed>  $settings
     * @return array{created: int, variants: int}
     */
    public function commit(ExamImport $import, Exam $exam, array $settings): array
    {
        if (! $import->isDraft()) {
            throw ValidationException::withMessages(['import' => 'Bu import allaqachon saqlangan.']);
        }

        $selected = $this->selectedQuestions($import);
        if ($selected === []) {
            throw ValidationException::withMessages(['import' => 'Saqlash uchun kamida bitta savolni belgilang.']);
        }

        $this->validateQuestions($selected);

        $replace = ($settings['mode'] ?? 'append') === 'replace';
        if ($replace && $exam->results()->exists()) {
            throw ValidationException::withMessages(['mode' => 'Imtihonni topshirganlar bor — mavjud savollarni almashtirib bo‘lmaydi. “Qo‘shish” rejimini tanlang.']);
        }

        $updatePlan = (bool) ($settings['update_plan'] ?? false);
        $projected = $this->projectStats($exam, $selected, $replace);

        if ($updatePlan) {
            $required = max(array_column($projected, 'count'));
            $total = max(array_column($projected, 'points'));
            if (count(array_unique(array_column($projected, 'points'))) > 1) {
                $details = implode(', ', array_map(
                    static fn ($s) => ($s['variant'] === null ? 'umumiy' : $s['variant'].'-variant').': '.$s['points'],
                    $projected
                ));
                throw ValidationException::withMessages(['plan' => "Har bir variantda ballar yig‘indisi bir xil bo‘lishi kerak ({$details})."]);
            }
        } else {
            $required = (int) $exam->required_questions;
            $total = (int) $exam->total_points;
            foreach ($projected as $stat) {
                $label = $stat['variant'] === null ? '' : $stat['variant'].'-variantda ';
                if ($stat['points'] > $total) {
                    throw ValidationException::withMessages(['plan' => "{$label}ballar yig‘indisi ({$stat['points']}) imtihon umumiy balidan ({$total}) oshib ketdi. “Imtihon rejasini yangilash”ni belgilang yoki ballarni kamaytiring."]);
                }
                if ($stat['count'] > $required) {
                    throw ValidationException::withMessages(['plan' => "{$label}savollar soni ({$stat['count']}) rejadagidan ({$required}) ko‘p. “Imtihon rejasini yangilash”ni belgilang."]);
                }
            }
        }

        $passing = (int) ($settings['passing_points'] ?? $exam->passing_points);
        if ($passing > $total || $passing < 1) {
            $passing = max(1, (int) floor($total / 2));
        }

        $uploadedPaths = [];

        try {
            $created = DB::transaction(function () use ($exam, $import, $selected, $replace, $updatePlan, $required, $total, $passing, $settings, &$uploadedPaths): int {
                if ($replace) {
                    $exam->questions()->get()->each(fn (Question $question) => $question->delete());
                }

                $sortOrder = (int) $exam->questions()->max('sort_order');
                $created = 0;

                foreach ($selected as $item) {
                    $question = $item['question'];
                    $isText = $question['type'] === Question::TYPE_TEXT;
                    $imagePath = $this->publishImage($import, $question['image'] ?? null);
                    if ($imagePath !== null) {
                        $uploadedPaths[] = $imagePath;
                    }

                    $model = Question::query()->create([
                        'exam_id' => $exam->id,
                        'variant' => $item['variant'],
                        'body' => $question['body'],
                        'image_path' => $imagePath,
                        'sort_order' => ++$sortOrder,
                        'points' => (int) $question['points'],
                        'question_type' => $question['type'],
                        'model_answer' => $isText ? ($question['model_answer'] ?? null) : null,
                    ]);

                    if (! $isText) {
                        foreach ($question['options'] as $option) {
                            Option::query()->create([
                                'question_id' => $model->id,
                                'label' => $option['label'],
                                'body' => $option['body'],
                                'is_correct' => $option['label'] === $question['correct_label'],
                            ]);
                        }
                    }
                    $created++;
                }

                $attributes = [
                    'shuffle_questions' => (bool) ($settings['shuffle_questions'] ?? $exam->shuffle_questions ?? true),
                    'shuffle_options' => (bool) ($settings['shuffle_options'] ?? $exam->shuffle_options ?? true),
                ];
                if ($updatePlan) {
                    $attributes['required_questions'] = $required;
                    $attributes['total_points'] = $total;
                    $attributes['passing_points'] = $passing;
                }
                $exam->forceFill($attributes)->save();

                $import->forceFill(['status' => ExamImport::STATUS_SAVED, 'saved_at' => now()])->save();

                return $created;
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedPaths as $path) {
                $this->imageService->deleteImage($path);
            }

            throw $exception;
        }

        $exam->refresh()->syncActiveFromQuestions();
        forget_public_exam_caches();
        $this->importService->deleteDraftFiles($import);

        Log::info('exam.import.committed', [
            'exam_id' => (int) $exam->id,
            'import_id' => (int) $import->id,
            'created' => $created,
            'replace' => $replace,
            'update_plan' => $updatePlan,
        ]);

        return ['created' => $created, 'variants' => count(array_filter(array_unique(array_column($selected, 'variant')), static fn ($v) => $v !== null))];
    }

    /**
     * @return list<array{variant: int|null, question: array<string, mixed>, position: string}>
     */
    public function selectedQuestions(ExamImport $import): array
    {
        $variants = $import->variants();
        $numbered = count(array_filter($variants, static fn ($v) => $v['number'] !== null)) > 0;
        $selected = [];

        foreach ($variants as $variant) {
            foreach ($variant['questions'] as $index => $question) {
                $include = $question['include'] ?? ($question['duplicate_of'] === null);
                if (! $include) {
                    continue;
                }
                $selected[] = [
                    'variant' => $numbered ? $variant['number'] : null,
                    'question' => $question,
                    'position' => ($variant['number'] !== null ? $variant['number'].'-variant, ' : '').($index + 1).'-savol',
                ];
            }
        }

        return $selected;
    }

    /**
     * @param  list<array{variant: int|null, question: array<string, mixed>, position: string}>  $selected
     */
    private function validateQuestions(array $selected): void
    {
        $errors = [];
        foreach ($selected as $item) {
            $question = $item['question'];
            if (trim(strip_tags((string) $question['body'])) === '' && ! str_contains((string) $question['body'], '<table') && empty($question['image'])) {
                $errors[] = $item['position'].': savol matni bo‘sh.';
            }
            if ($question['type'] === Question::TYPE_MCQ) {
                if (count($question['options']) < 2) {
                    $errors[] = $item['position'].': kamida 2 ta javob varianti kerak.';
                } elseif ($question['correct_label'] === null || ! in_array($question['correct_label'], array_column($question['options'], 'label'), true)) {
                    $errors[] = $item['position'].': to‘g‘ri javob belgilanmagan.';
                }
            }
        }

        if ($errors !== []) {
            $shown = array_slice($errors, 0, 12);
            if (count($errors) > 12) {
                $shown[] = 'va yana '.(count($errors) - 12).' ta savol.';
            }
            throw ValidationException::withMessages(['questions' => $shown]);
        }
    }

    /**
     * Saqlangandan keyingi har bir variant bo'yicha savollar soni va ballar yig'indisi.
     *
     * @param  list<array{variant: int|null, question: array<string, mixed>, position: string}>  $selected
     * @return list<array{variant: int|null, count: int, points: int}>
     */
    public function projectStats(Exam $exam, array $selected, bool $replace): array
    {
        $shared = ['count' => 0, 'points' => 0];
        $perVariant = [];

        if (! $replace) {
            foreach ($exam->questions()->get(['id', 'variant', 'points']) as $question) {
                if ($question->variant === null) {
                    $shared['count']++;
                    $shared['points'] += (int) $question->points;
                } else {
                    $perVariant[$question->variant] ??= ['count' => 0, 'points' => 0];
                    $perVariant[$question->variant]['count']++;
                    $perVariant[$question->variant]['points'] += (int) $question->points;
                }
            }
        }

        foreach ($selected as $item) {
            if ($item['variant'] === null) {
                $shared['count']++;
                $shared['points'] += (int) $item['question']['points'];
            } else {
                $perVariant[$item['variant']] ??= ['count' => 0, 'points' => 0];
                $perVariant[$item['variant']]['count']++;
                $perVariant[$item['variant']]['points'] += (int) $item['question']['points'];
            }
        }

        if ($perVariant === []) {
            return [['variant' => null, 'count' => $shared['count'], 'points' => $shared['points']]];
        }

        ksort($perVariant);
        $stats = [];
        foreach ($perVariant as $variant => $item) {
            $stats[] = ['variant' => (int) $variant, 'count' => $item['count'] + $shared['count'], 'points' => $item['points'] + $shared['points']];
        }

        return $stats;
    }

    private function publishImage(ExamImport $import, ?string $draftPath): ?string
    {
        if ($draftPath === null || ! str_starts_with($draftPath, ExamImportService::draftDirectory($import).'/')) {
            return null;
        }

        $disk = Storage::disk(ExamImportService::IMAGE_DISK);
        if (! $disk->exists($draftPath)) {
            return null;
        }

        $absolute = $disk->path($draftPath);
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($absolute);
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            return null;
        }

        $upscaled = $this->upscaleSmallImage($absolute);

        try {
            // ImageService rasmni qayta kodlaydi va o'lchamini kichraytiradi (EXIF va yashirin ma'lumotlar tushib qoladi).
            return $this->imageService->uploadAndOptimize(
                new UploadedFile($upscaled ?? $absolute, basename($absolute), $upscaled ? 'image/png' : $mime, null, true),
                'exam-questions',
                1600,
                1200
            );
        } finally {
            if ($upscaled !== null) {
                @unlink($upscaled);
            }
        }
    }

    /**
     * PDF'dan olingan kichik rasmlar (belgi, emoji) ImageService'ning 50×50 cheklovidan o'tishi uchun kattalashtiriladi.
     */
    private function upscaleSmallImage(string $path): ?string
    {
        $info = @getimagesize($path);
        if ($info === false || ($info[0] >= 50 && $info[1] >= 50) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($path));
        if ($source === false) {
            return null;
        }

        $factor = (int) ceil(50 / max(1, min($info[0], $info[1])));
        $width = min(1600, $info[0] * $factor);
        $height = min(1600, $info[1] * $factor);
        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $info[0], $info[1]);

        $target = tempnam(sys_get_temp_dir(), 'eiimg').'.png';
        imagepng($canvas, $target);
        imagedestroy($canvas);
        imagedestroy($source);

        return $target;
    }

    private function deleteDraftImage(ExamImport $import, ?string $path): void
    {
        if ($path !== null && str_starts_with($path, ExamImportService::draftDirectory($import).'/')) {
            Storage::disk(ExamImportService::IMAGE_DISK)->delete($path);
        }
    }
}
