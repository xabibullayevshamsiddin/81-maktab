<?php

namespace App\Services\ExamImport;

use App\Models\Exam;
use App\Models\ExamImport;
use App\Models\User;
use App\Services\ExamImport\Extractors\DocxExtractor;
use App\Services\ExamImport\Extractors\PdfExtractor;
use App\Services\ExamImport\Extractors\TextExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Fayl(lar)dan import qoralamasini yaratadi:
 * tekshirish -> matn/jadval/rasmlarni ajratish -> AI (bo'lsa) yoki matn-parser -> qoralama (ExamImport).
 */
class ExamImportService
{
    public const IMAGE_DISK = 'local';

    public function __construct(
        private readonly PdfExtractor $pdfExtractor,
        private readonly DocxExtractor $docxExtractor,
        private readonly TextExtractor $textExtractor,
        private readonly TextQuestionParser $parser,
        private readonly AiQuestionExtractor $ai,
        private readonly DraftBuilder $builder,
        private readonly DuplicateDetector $duplicates,
    ) {}

    /**
     * Laravel validatsiya qoidalari (fayl turi va hajmi). Chuqur tekshiruv validateFile() da.
     *
     * @return array<string, mixed>
     */
    public static function rules(string $field = 'files', bool $required = true): array
    {
        $extensions = implode(',', array_keys((array) config('exam_import.types', [])));

        return [
            $field => [$required ? 'required' : 'nullable', 'array', 'min:1', 'max:'.(int) config('exam_import.max_files', 10)],
            $field.'.*' => ['file', 'max:'.(int) config('exam_import.max_kb', 15360), 'extensions:'.$extensions],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(string $field = 'files'): array
    {
        $max = (int) round((int) config('exam_import.max_kb', 15360) / 1024);

        return [
            $field.'.required' => 'Kamida bitta fayl tanlang.',
            $field.'.max' => 'Bir martada ko‘pi bilan '.(int) config('exam_import.max_files', 10).' ta fayl yuklash mumkin.',
            $field.'.*.max' => 'Har bir fayl hajmi '.$max.' MB dan oshmasligi kerak.',
            $field.'.*.extensions' => 'Faqat PDF, Word (DOCX), TXT yoki rasm (JPG, PNG, WEBP) fayl yuklang.',
            $field.'.*.file' => 'Fayl yuklanmadi, qayta urinib ko‘ring.',
        ];
    }

    public function aiAvailable(): bool
    {
        return $this->ai->available();
    }

    public function visionAvailable(): bool
    {
        return $this->ai->visionAvailable();
    }

    /**
     * @param  list<UploadedFile>  $files
     */
    public function import(Exam $exam, ?User $user, array $files, bool $useAi = true): ExamImport
    {
        // Vaqt chegarasini faqat oshiramiz: 0 (cheksiz, CLI) yoki kattaroq qiymatni hech qachon kamaytirmaymiz.
        $wanted = max(120, (int) config('exam_import.ai.timeout', 60) * 3 + 30);
        $current = (int) ini_get('max_execution_time');
        if ($current !== 0 && $current < $wanted && function_exists('set_time_limit')) {
            @set_time_limit($wanted);
        }

        $this->cleanupStaleDrafts();

        // Avval barcha fayllarni tekshiramiz — biror fayl yaroqsiz bo'lsa hech narsa yaratilmaydi.
        $checked = [];
        foreach (array_values($files) as $index => $file) {
            $checked[] = $this->validateFile($file, 'files.'.$index);
        }

        $import = ExamImport::query()->create([
            'exam_id' => $exam->id,
            'user_id' => $user?->id,
            'source_name' => mb_substr(implode(', ', array_map(static fn ($f) => $f['name'], $checked)), 0, 255),
            'source_type' => count($checked) > 1 ? 'multi' : $checked[0]['type'],
            'source_size' => array_sum(array_map(static fn ($f) => $f['size'], $checked)),
            'source_hash' => hash('sha256', implode('|', array_map(static fn ($f) => $f['hash'], $checked))),
            'status' => ExamImport::STATUS_DRAFT,
            'parser' => 'text',
            'payload' => ['title' => null, 'variants' => []],
        ]);

        $allVariants = [];
        $warnings = [];
        $parsers = [];
        $title = null;
        $sequence = 0;
        $multiple = count($checked) > 1;
        $nextVariant = 1;

        foreach ($checked as $fileIndex => $file) {
            $prefix = $multiple ? $file['name'].': ' : '';
            $document = $this->extract($file);
            foreach ($document->warnings as $warning) {
                $warnings[] = $prefix.$warning;
            }

            [$raw, $parserUsed, $fileWarnings] = $this->recognize($document, $useAi);
            $parsers[] = $parserUsed;
            foreach ($fileWarnings as $warning) {
                $warnings[] = $prefix.$warning;
            }

            if ($raw === null || $raw['variants'] === []) {
                $warnings[] = $prefix.'Faylda savollar topilmadi.';

                continue;
            }

            $title ??= $raw['title'] ?? null;
            $imagePaths = $this->storeImages($import, $document, $raw['variants'], $fileIndex);
            $variants = $this->builder->variants($raw['variants'], $imagePaths, $sequence);

            // Bir nechta fayl: har bir variantsiz fayl alohida variant bo'ladi (raqam fayl nomidan yoki tartib bo'yicha).
            if ($multiple) {
                $fromName = self::variantFromFileName($file['name']);
                foreach ($variants as &$variant) {
                    if ($variant['number'] === null) {
                        $variant['number'] = $fromName ?? $nextVariant;
                        $fromName = null;
                    }
                    $nextVariant = max($nextVariant, $variant['number'] + 1);
                }
                unset($variant);
            }

            foreach ($variants as $variant) {
                $key = $variant['number'] === null ? 'shared' : (string) $variant['number'];
                if (isset($allVariants[$key])) {
                    array_push($allVariants[$key]['questions'], ...$variant['questions']);
                } else {
                    $allVariants[$key] = $variant;
                }
            }
        }

        $variants = array_values($allVariants);
        usort($variants, static fn ($a, $b) => [$a['number'] !== null, $a['number']] <=> [$b['number'] !== null, $b['number']]);

        $variants = $this->limitQuestions($variants, $warnings);
        $variants = $this->duplicates->mark($variants, $exam);

        $parser = match (true) {
            in_array('ai_vision', $parsers, true) => 'ai_vision',
            in_array('ai', $parsers, true) && (in_array('text', $parsers, true) || in_array('text_ai', $parsers, true)) => 'mixed',
            in_array('ai', $parsers, true) => 'ai',
            in_array('text_ai', $parsers, true) => 'text_ai',
            default => 'text',
        };

        $import->update([
            'parser' => $parser,
            'payload' => ['title' => $title, 'variants' => $variants],
            'warnings' => array_values(array_unique($warnings)),
            'meta' => [
                'files' => array_map(static fn ($f) => ['name' => $f['name'], 'type' => $f['type'], 'size' => $f['size']], $checked),
                'ai_available' => $this->ai->available(),
                'ai_requested' => $useAi,
            ],
        ]);

        Log::info('exam.import.parsed', [
            'exam_id' => (int) $exam->id,
            'import_id' => (int) $import->id,
            'parser' => $parser,
            'questions' => $import->questionCount(),
            'variants' => count($variants),
        ]);

        return $import;
    }

    /**
     * @param  array{path: string, name: string, type: string, size: int, hash: string, mime: string}  $file
     */
    private function extract(array $file): ExtractedDocument
    {
        return match ($file['type']) {
            'pdf' => $this->pdfExtractor->extract((string) file_get_contents($file['path']), $file['name']),
            'docx' => $this->docxExtractor->extract($file['path'], $file['name']),
            'txt' => $this->textExtractor->extract((string) file_get_contents($file['path']), $file['name']),
            default => new ExtractedDocument('image', [], [], 1, (string) file_get_contents($file['path']), $file['mime'], [], $file['name']),
        };
    }

    /**
     * AI va matn-parser natijalaridan eng yaxshisini tanlaydi.
     *
     * @return array{0: array<string, mixed>|null, 1: string, 2: list<string>}
     */
    private function recognize(ExtractedDocument $document, bool $useAi): array
    {
        $warnings = [];
        $text = $document->hasUsableText() ? $this->parser->parse($document) : null;
        $textCount = $text === null ? 0 : self::countQuestions($text['variants']);
        foreach ($text['warnings'] ?? [] as $warning) {
            $warnings[] = $warning;
        }

        $canUseAi = $useAi && $this->ai->available() && ($document->hasUsableText() || $this->ai->visionAvailable());

        // Matn qatlami toza ajralgan bo'lsa — savol/javob matni fayldagidek (parserdan) olinadi,
        // AI faqat javob taklifi uchun ishlatiladi: matn o'zgarmaydi va tezroq.
        if ($canUseAi && $text !== null && self::isCleanParse($text['variants'])) {
            $variants = $this->applySuggestions($text['variants'], $warnings);

            return [['title' => $text['title'] ?? null, 'variants' => $variants], 'text_ai', $warnings];
        }

        if ($canUseAi) {
            $ai = $this->ai->extract($document);
            $aiCount = $ai === null ? 0 : self::countQuestions($ai['variants']);

            if ($ai !== null && $aiCount > 0 && $aiCount >= (int) floor($textCount * 0.6)) {
                // Matn-parser topgan kalitni AI savollariga ham qo'llaymiz (AI ko'rmagan bo'lsa).
                if ($text !== null) {
                    $ai['variants'] = $this->transferKeys($ai['variants'], $text['variants']);
                }
                if ($text !== null && $textCount > $aiCount) {
                    $warnings[] = "AI {$aiCount} ta savol topdi, oddiy tahlil esa {$textCount} ta — yetishmayotgan savollarni tekshiring.";
                }

                $ai['variants'] = $this->applySuggestions($ai['variants'], $warnings);

                return [
                    ['title' => $ai['title'] ?? ($text['title'] ?? null), 'variants' => $ai['variants']],
                    $ai['mode'] === 'vision' ? 'ai_vision' : 'ai',
                    $warnings,
                ];
            }

            $warnings[] = $ai === null
                ? 'AI tahlili ishlamadi — oddiy matn tahlili natijasi ko‘rsatilmoqda. Jadval va formatlashni tekshiring.'
                : 'AI kam savol topdi — oddiy matn tahlili natijasi ko‘rsatilmoqda.';
        } elseif (! $document->hasUsableText()) {
            $warnings[] = $document->sourceType === 'image'
                ? 'Rasm/skanni o‘qish uchun AI (Gemini) sozlanmagan. Matnli PDF, DOCX yoki TXT yuklang.'
                : 'Faylda matn qatlami yo‘q (skan qilingan). Uni o‘qish uchun AI (Gemini) sozlanmagan.';
        }

        return [$text, 'text', $warnings];
    }

    /**
     * Har bir test savolida kamida 2 ta javob bo'lsa — parser natijasi ishonchli.
     *
     * @param  list<array<string, mixed>>  $variants
     */
    private static function isCleanParse(array $variants): bool
    {
        $count = 0;
        foreach ($variants as $variant) {
            foreach ($variant['questions'] as $question) {
                $count++;
                if (count((array) ($question['options'] ?? [])) < 2) {
                    return false;
                }
            }
        }

        return $count > 0;
    }

    /**
     * Fayldan to'g'ri javob topilmagan test savollariga AI javob taklifini qo'shadi.
     *
     * @param  list<array<string, mixed>>  $variants
     * @param  list<string>  $warnings
     * @return list<array<string, mixed>>
     */
    private function applySuggestions(array $variants, array &$warnings): array
    {
        $questions = [];
        foreach ($variants as $v => $variant) {
            foreach ($variant['questions'] as $q => $question) {
                $options = [];
                foreach ((array) ($question['options'] ?? []) as $index => $option) {
                    $label = (string) ($option['label'] ?? '') ?: chr(ord('A') + $index);
                    $options[$label] = trim(html_entity_decode(strip_tags((string) ($option['rich'] ?? $option['plain'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }
                if (count($options) < 2 || ($question['suggested_label'] ?? null) !== null) {
                    continue;
                }
                $body = implode("\n", array_map(static function ($part) {
                    // Jadval katakchalari " | " bilan ajratiladi — AI uchun o'qiladigan matn.
                    $html = (string) preg_replace('#</t[dh]>#i', ' | ', (string) ($part['rich'] ?? ''));
                    $html = (string) preg_replace('#</tr>|<br\s*/?>#i', "\n", $html);

                    return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }, (array) ($question['body_parts'] ?? [])));
                $questions["{$v}:{$q}"] = ['question' => ExtractedDocument::scrubPersonalData($body), 'options' => array_map([ExtractedDocument::class, 'scrubPersonalData'], $options)];
            }
        }

        if ($questions === []) {
            return $variants;
        }

        $answers = $this->ai->suggestAnswers($questions);
        foreach ($answers as $id => $answer) {
            [$v, $q] = array_map('intval', explode(':', $id));
            if ($answer['confidence'] >= 0.4) {
                $variants[$v]['questions'][$q]['suggested_label'] = $answer['label'];
            }
        }

        if ($answers === []) {
            $warnings[] = 'AI javob takliflarini bera olmadi — to‘g‘ri javoblarni o‘zingiz belgilang.';
        }

        return $variants;
    }

    /**
     * @param  list<array<string, mixed>>  $aiVariants
     * @param  list<array<string, mixed>>  $textVariants
     * @return list<array<string, mixed>>
     */
    private function transferKeys(array $aiVariants, array $textVariants): array
    {
        $keys = [];
        foreach ($textVariants as $variant) {
            foreach ($variant['questions'] as $question) {
                if (($question['key_label'] ?? null) !== null) {
                    $keys[(string) $variant['number']][(int) $question['number']] = $question['key_label'];
                }
            }
        }
        if ($keys === []) {
            return $aiVariants;
        }

        foreach ($aiVariants as &$variant) {
            $variantKeys = $keys[(string) $variant['number']] ?? (count($keys) === 1 ? reset($keys) : null);
            if (! is_array($variantKeys)) {
                continue;
            }
            foreach ($variant['questions'] as &$question) {
                if (($question['key_label'] ?? null) === null && isset($variantKeys[(int) $question['number']])) {
                    $question['key_label'] = $variantKeys[(int) $question['number']];
                }
            }
            unset($question);
        }
        unset($variant);

        return $aiVariants;
    }

    /**
     * Savollarga biriktirilgan rasmlarni vaqtinchalik (yopiq) diskka saqlaydi.
     *
     * @param  list<array<string, mixed>>  $rawVariants
     * @return array<int, string|null>
     */
    private function storeImages(ExamImport $import, ExtractedDocument $document, array $rawVariants, int $fileIndex): array
    {
        $used = [];
        foreach ($rawVariants as $variant) {
            foreach ($variant['questions'] as $question) {
                foreach ((array) ($question['images'] ?? []) as $index) {
                    $used[(int) $index] = true;
                }
            }
        }

        $paths = [];
        foreach (array_keys($used) as $index) {
            $image = $document->images[$index] ?? null;
            if ($image === null) {
                continue;
            }
            $info = @getimagesizefromstring($image['data']);
            if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true)) {
                continue;
            }
            $ext = match ($info[2]) {
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_GIF => 'gif',
                IMAGETYPE_WEBP => 'webp',
                default => 'png',
            };
            $path = self::draftDirectory($import).'/f'.$fileIndex.'-'.$index.'.'.$ext;
            Storage::disk(self::IMAGE_DISK)->put($path, $image['data']);
            $paths[$index] = $path;
        }

        return $paths;
    }

    /**
     * @param  list<array<string, mixed>>  $variants
     * @param  list<string>  $warnings
     * @return list<array<string, mixed>>
     */
    private function limitQuestions(array $variants, array &$warnings): array
    {
        $max = (int) config('exam_import.max_questions', 600);
        $total = 0;
        foreach ($variants as $v => $variant) {
            $room = max(0, $max - $total);
            if (count($variant['questions']) > $room) {
                $variants[$v]['questions'] = array_slice($variant['questions'], 0, $room);
                $warnings[] = "Bir importda ko‘pi bilan {$max} ta savol — qolganlari olinmadi.";
            }
            $total += count($variants[$v]['questions']);
        }

        return array_values(array_filter($variants, static fn ($v) => $v['questions'] !== []));
    }

    /**
     * Fayl turini kengaytma, MIME (finfo) va ichki tuzilma bo'yicha tekshiradi.
     *
     * @return array{path: string, name: string, type: string, size: int, hash: string, mime: string}
     */
    public function validateFile(UploadedFile $file, string $field = 'files'): array
    {
        $fail = static fn (string $message) => throw ValidationException::withMessages([$field => $message]);

        if (! $file->isValid()) {
            $fail('Fayl yuklanmadi, qayta urinib ko‘ring.');
        }

        $name = mb_substr(basename(str_replace('\\', '/', (string) $file->getClientOriginalName())), 0, 180);
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $types = (array) config('exam_import.types', []);
        if (! isset($types[$extension])) {
            $fail('“'.$name.'” — bu turdagi fayl qo‘llab-quvvatlanmaydi. PDF, DOCX, TXT yoki rasm yuklang.');
        }

        $size = (int) $file->getSize();
        if ($size <= 0) {
            $fail('“'.$name.'” — fayl bo‘sh.');
        }
        if ($size > (int) config('exam_import.max_kb', 15360) * 1024) {
            $fail('“'.$name.'” — fayl hajmi juda katta.');
        }

        $path = (string) $file->getRealPath();
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (! in_array($mime, $types[$extension], true)) {
            $fail('“'.$name.'” — fayl mazmuni kengaytmasiga mos emas.');
        }

        $head = (string) file_get_contents($path, false, null, 0, 1024);
        $type = $extension === 'jpeg' ? 'jpg' : $extension;

        if ($type === 'pdf' && ! str_contains($head, '%PDF')) {
            $fail('“'.$name.'” — yaroqli PDF emas.');
        }

        if ($type === 'docx') {
            $zip = new \ZipArchive();
            if ($zip->open($path) !== true || $zip->locateName('word/document.xml') === false) {
                $fail('“'.$name.'” — yaroqli Word (DOCX) fayl emas. Eski .doc faylni DOCX qilib saqlang.');
            }
            $zip->close();
        }

        if ($type === 'txt' && (str_contains($head, "\0") && ! str_starts_with($head, "\xFF\xFE") && ! str_starts_with($head, "\xFE\xFF"))) {
            $fail('“'.$name.'” — matnli fayl emas.');
        }

        if (in_array($type, ['jpg', 'png', 'webp'], true) && @getimagesize($path) === false) {
            $fail('“'.$name.'” — rasmni o‘qib bo‘lmadi.');
        }

        return [
            'path' => $path,
            'name' => $name,
            'type' => $type,
            'size' => $size,
            'hash' => (string) hash_file('sha256', $path),
            'mime' => $mime,
        ];
    }

    public static function draftDirectory(ExamImport $import): string
    {
        return 'exam-imports/'.$import->id;
    }

    public function deleteDraftFiles(ExamImport $import): void
    {
        Storage::disk(self::IMAGE_DISK)->deleteDirectory(self::draftDirectory($import));
    }

    public function cleanupStaleDrafts(): void
    {
        $days = max(1, (int) config('exam_import.draft_ttl_days', 7));

        ExamImport::query()
            ->where('status', ExamImport::STATUS_DRAFT)
            ->where('updated_at', '<', now()->subDays($days))
            ->limit(50)
            ->get()
            ->each(function (ExamImport $import): void {
                $this->deleteDraftFiles($import);
                $import->delete();
            });
    }

    public static function variantFromFileName(string $name): ?int
    {
        if (preg_match('/(\d{1,2})\s*[-_ .]?\s*(?:variant|вариант|var)\b/iu', $name, $m)
            || preg_match('/(?:variant|вариант|var)\s*[-_ .#№]?\s*(\d{1,2})/iu', $name, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    /**
     * @param  list<array<string, mixed>>  $variants
     */
    private static function countQuestions(array $variants): int
    {
        return array_sum(array_map(static fn ($v) => count((array) ($v['questions'] ?? [])), $variants));
    }
}
