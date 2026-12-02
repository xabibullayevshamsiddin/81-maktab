<?php

namespace App\Services\ExamImport;

use App\Models\Question;

/**
 * Parser yoki AI natijasini (xom) import qoralamasining yagona tuzilmasiga keltiradi:
 * HTML tozalanadi, javob harflari tartiblanadi, to'g'ri javob manbasi va ogohlantirishlar belgilanadi.
 */
class DraftBuilder
{
    public const MAX_OPTIONS = 6;

    private const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

    /**
     * @param  list<array<string, mixed>>  $rawVariants
     * @param  array<int, string|null>  $imagePaths  rasm indeksi => vaqtinchalik saqlangan yo'l
     * @return list<array<string, mixed>>
     */
    public function variants(array $rawVariants, array $imagePaths, int &$sequence): array
    {
        $variants = [];

        foreach ($rawVariants as $rawVariant) {
            $questions = [];
            foreach ((array) ($rawVariant['questions'] ?? []) as $rawQuestion) {
                $question = $this->question($rawQuestion, $imagePaths, ++$sequence);
                if ($question !== null) {
                    $questions[] = $question;
                }
            }

            if ($questions !== []) {
                $variants[] = [
                    'number' => isset($rawVariant['number']) && $rawVariant['number'] !== null ? (int) $rawVariant['number'] : null,
                    'questions' => $questions,
                ];
            }
        }

        return $variants;
    }

    /**
     * @param  array<string, mixed>  $raw
     * @param  array<int, string|null>  $imagePaths
     * @return array<string, mixed>|null
     */
    public function question(array $raw, array $imagePaths, int $sequence): ?array
    {
        $warnings = [];

        $bodyParts = [];
        foreach ((array) ($raw['body_parts'] ?? []) as $part) {
            $rich = trim((string) ($part['rich'] ?? ''));
            if ($rich !== '') {
                $bodyParts[] = $rich;
            }
        }
        $body = $this->clean(implode('<br>', $bodyParts), $warnings);

        $options = [];
        foreach ((array) ($raw['options'] ?? []) as $option) {
            $optionBody = $this->clean((string) ($option['rich'] ?? ''), $warnings);
            if (trim(strip_tags($optionBody)) === '' && trim((string) ($option['plain'] ?? '')) === '') {
                continue;
            }
            $options[] = [
                'source_label' => (string) ($option['label'] ?? ''),
                'body' => $optionBody,
                'marked' => (bool) ($option['marked'] ?? false),
            ];
        }

        if (trim(strip_tags($body)) === '' && $options === [] && ! str_contains($body, '<table')) {
            return null;
        }

        if (count($options) > self::MAX_OPTIONS) {
            $warnings[] = 'Javoblar soni '.count($options).' ta — faqat birinchi '.self::MAX_OPTIONS.' tasi olindi.';
            $options = array_slice($options, 0, self::MAX_OPTIONS);
        }

        $type = ($raw['type'] ?? null) === 'text' || count($options) < 2 ? Question::TYPE_TEXT : Question::TYPE_MCQ;
        if ($type === Question::TYPE_TEXT && $options !== []) {
            $warnings[] = 'Faqat bitta javob varianti topildi — ochiq savol sifatida olindi. Kerak bo‘lsa test turiga o‘tkazing.';
        } elseif ($type === Question::TYPE_TEXT && ($raw['type'] ?? null) !== 'text') {
            $warnings[] = 'Javob variantlari topilmadi — ochiq (matnli) savol sifatida olindi.';
        }

        // Harflarni pozitsiya bo'yicha qayta qo'yamiz; manba harfi -> yangi harf xaritasi.
        $labelMap = [];
        $normalizedOptions = [];
        foreach ($options as $index => $option) {
            $label = self::LETTERS[$index];
            if ($option['source_label'] !== '') {
                $labelMap[mb_strtoupper($option['source_label'])] = $label;
            }
            $normalizedOptions[] = ['label' => $label, 'body' => $option['body'], 'marked' => $option['marked']];
        }

        $correct = null;
        $correctSource = null;
        if ($type === Question::TYPE_MCQ) {
            $keyLabel = $this->mapLabel($raw['key_label'] ?? null, $labelMap, count($normalizedOptions));
            if ($keyLabel !== null) {
                $correct = $keyLabel;
                $correctSource = 'key';
            } else {
                $marked = array_values(array_filter($normalizedOptions, static fn ($o) => $o['marked']));
                if (count($marked) === 1) {
                    $correct = $marked[0]['label'];
                    $correctSource = 'marked';
                }
            }

            if (count($normalizedOptions) < 4) {
                $warnings[] = count($normalizedOptions).' ta javob varianti topildi — yetishmayotganini qo‘shing yoki tekshiring.';
            }
        }

        $suggested = $type === Question::TYPE_MCQ
            ? $this->mapLabel($raw['suggested_label'] ?? null, $labelMap, count($normalizedOptions))
            : null;

        $sourcePoints = isset($raw['source_points']) && is_numeric($raw['source_points']) ? (float) $raw['source_points'] : null;
        $points = 1;
        if ($sourcePoints !== null && $sourcePoints > 0) {
            $points = max(1, min(1000, (int) round($sourcePoints)));
            if (abs($sourcePoints - round($sourcePoints)) > 0.001) {
                $warnings[] = 'Faylda ball '.rtrim(rtrim(number_format($sourcePoints, 2, ',', ''), '0'), ',').' (kasr). Saytda ball butun son — '.$points.' qo‘yildi, tekshiring.';
            }
        }

        $images = array_values(array_filter(array_map(
            static fn ($index) => $imagePaths[(int) $index] ?? null,
            (array) ($raw['images'] ?? [])
        )));
        if (count($images) > 1) {
            $warnings[] = 'Savolda '.count($images).' ta rasm bor edi — birinchisi biriktirildi.';
        }

        return [
            'key' => 'q'.$sequence,
            'number' => isset($raw['number']) && is_numeric($raw['number']) ? (int) $raw['number'] : null,
            'type' => $type,
            'body' => $body,
            'options' => array_map(static fn ($o) => ['label' => $o['label'], 'body' => $o['body']], $normalizedOptions),
            'correct_label' => $correct,
            'correct_source' => $correctSource,
            'suggested_label' => $suggested,
            'source_points' => $sourcePoints,
            'level' => isset($raw['level']) && is_string($raw['level']) && $raw['level'] !== '' ? mb_substr($raw['level'], 0, 8) : null,
            'points' => $points,
            'model_answer' => null,
            'image' => $images[0] ?? null,
            'duplicate_of' => null,
            'warnings' => array_values(array_unique($warnings)),
        ];
    }

    /**
     * Preview'da tahrirlangan HTML ni saqlashdan oldin tozalash.
     */
    public static function sanitize(?string $html): string
    {
        $warnings = [];

        return (new self())->clean((string) $html, $warnings);
    }

    /**
     * @param  array<string, string>  $labelMap
     */
    private function mapLabel(mixed $label, array $labelMap, int $optionCount): ?string
    {
        if (! is_string($label) || trim($label) === '') {
            return null;
        }

        $label = mb_strtoupper(trim($label));
        $label = ['А' => 'A', 'Б' => 'B', 'В' => 'C', 'Г' => 'D', 'Д' => 'E', 'Е' => 'F'][$label] ?? $label;
        $mapped = $labelMap[$label] ?? $label;
        $index = array_search($mapped, self::LETTERS, true);

        return $index !== false && $index < $optionCount ? $mapped : null;
    }

    /**
     * @param  list<string>  $warnings
     */
    private function clean(string $html, array &$warnings): string
    {
        if (str_contains($html, "\u{FFFD}")) {
            $warnings[] = 'Matnda o‘qib bo‘lmagan belgi bor ([?] bilan belgilandi) — bu rasm, emoji yoki maxsus belgi bo‘lishi mumkin.';
            $html = (string) preg_replace('/\x{FFFD}+/u', '[?]', $html);
        }

        // Ortiqcha bo'shliqlar va bo'sh teglar.
        $html = (string) preg_replace('/[ \t\x{00A0}]+/u', ' ', $html);
        $html = (string) preg_replace('#<(i|b|u|sup|sub)>\s*</\1>#u', ' ', $html);
        $html = (string) preg_replace('#\s+(</(?:i|b|u|sup|sub)>)#u', '$1 ', $html);
        $html = (string) preg_replace('#(<br\s*/?>\s*){3,}#i', '<br><br>', $html);
        $html = trim((string) preg_replace('#^(\s*<br\s*/?>)+|(<br\s*/?>\s*)+$#i', '', trim($html)));

        if (mb_strlen($html) > 12000) {
            $warnings[] = 'Matn juda uzun edi va qisqartirildi.';
            $html = mb_substr($html, 0, 12000);
        }

        // sanitize_exam_rich_text teg topmasa matnni o'zgarishsiz qaytaradi; DOM tozalash har doim ishlashi uchun
        // oxiriga <br> qo'shib, keyin olib tashlaymiz (matn allaqachon HTML-escape qilingan).
        $sanitized = sanitize_exam_rich_text($html.'<br>');
        $sanitized = (string) preg_replace('#(<br\s*/?>\s*)+$#i', '', trim($sanitized));

        return trim($sanitized);
    }
}
