<?php

namespace App\Services\ExamImport;

use App\Models\Exam;
use App\Support\ExamRichText;

/**
 * Takroriy savollarni aniqlash: bir variant ichida va imtihondagi mavjud savollar bilan.
 * (Turli variantlarda bir xil savol bo'lishi normal — ular takror hisoblanmaydi.)
 */
class DuplicateDetector
{
    private const THRESHOLD = 90.0;

    /**
     * @param  list<array<string, mixed>>  $variants
     * @return list<array<string, mixed>>
     */
    public function mark(array $variants, ?Exam $exam = null): array
    {
        $existing = [];
        if ($exam !== null) {
            foreach ($exam->questions()->with('options:id,question_id,body')->get(['id', 'body', 'variant']) as $question) {
                $existing[] = [
                    'variant' => $question->variant,
                    'signature' => $this->signature($question->body, $question->options->pluck('body')->all()),
                ];
            }
        }

        foreach ($variants as $v => $variant) {
            $seen = [];
            foreach ($variant['questions'] as $q => $question) {
                $signature = $this->signature($question['body'], array_column($question['options'], 'body'));
                if ($signature === '') {
                    continue;
                }

                foreach ($seen as $previous) {
                    if ($this->similar($signature, $previous['signature'])) {
                        $variants[$v]['questions'][$q]['duplicate_of'] = $previous['key'];
                        $variants[$v]['questions'][$q]['warnings'][] = 'Takroriy savol: shu variantdagi '.$previous['position'].'-savolga juda o‘xshash.';
                        break;
                    }
                }

                foreach ($existing as $item) {
                    if (($item['variant'] === null || $item['variant'] === $variant['number'] || $variant['number'] === null)
                        && $this->similar($signature, $item['signature'])) {
                        $variants[$v]['questions'][$q]['warnings'][] = 'Bu savol imtihonda allaqachon bor.';
                        $variants[$v]['questions'][$q]['duplicate_of'] ??= 'existing';
                        break;
                    }
                }

                $seen[] = ['key' => $question['key'], 'signature' => $signature, 'position' => $q + 1];
            }
        }

        return $variants;
    }

    /**
     * @param  list<string>  $options
     */
    public function signature(?string $body, array $options = []): string
    {
        $text = ExamRichText::plain($body).' | '.implode(' | ', array_map(static fn ($o) => ExamRichText::plain((string) $o), $options));
        $text = mb_strtolower($text);
        $text = (string) preg_replace('/[^\pL\pN|]+/u', ' ', $text);

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    private function similar(string $a, string $b): bool
    {
        if ($a === $b) {
            return true;
        }

        $lengthA = strlen($a);
        $lengthB = strlen($b);
        if ($lengthA < 12 || $lengthB < 12 || min($lengthA, $lengthB) / max($lengthA, $lengthB) < 0.8) {
            return false;
        }

        similar_text(substr($a, 0, 600), substr($b, 0, 600), $percent);

        return $percent >= self::THRESHOLD;
    }
}
