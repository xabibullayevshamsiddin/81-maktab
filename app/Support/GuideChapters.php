<?php

namespace App\Support;

/**
 * Video boblari (vaqt belgilari): "0:00 Kirish" ko'rinishidagi qatorlar.
 */
final class GuideChapters
{
    public const MAX_CHAPTERS = 40;

    /**
     * @return array<int, array{t: int, label: string}>
     */
    public static function parse(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $chapters = [];

        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (! preg_match('/^(?:(\d{1,2}):)?(\d{1,3}):(\d{2})\s*[-–—.:)]?\s*(.+)$/u', $line, $m)) {
                continue;
            }

            $seconds = ((int) $m[1]) * 3600 + ((int) $m[2]) * 60 + (int) $m[3];
            $label = mb_substr(trim($m[4]), 0, 120);

            if ($label === '' || (int) $m[3] > 59) {
                continue;
            }

            $chapters[$seconds] = ['t' => $seconds, 'label' => $label];

            if (count($chapters) >= self::MAX_CHAPTERS) {
                break;
            }
        }

        ksort($chapters);

        return array_values($chapters);
    }

    /**
     * @param  array<int, array{t?: mixed, label?: mixed}>|null  $chapters
     */
    public static function toText(?array $chapters): string
    {
        return collect($chapters ?? [])
            ->map(fn ($c) => self::formatTime((int) ($c['t'] ?? 0)).' '.trim((string) ($c['label'] ?? '')))
            ->implode("\n");
    }

    public static function formatTime(int $seconds): string
    {
        $seconds = max(0, $seconds);
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;

        return $h > 0
            ? sprintf('%d:%02d:%02d', $h, $m, $s)
            : sprintf('%d:%02d', $m, $s);
    }

    /** "12:30" / "1:02:03" / "90" → soniya; noto'g'ri bo'lsa null. */
    public static function parseDuration(?string $value): ?int
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d{1,5}$/', $value)) {
            return (int) $value;
        }

        if (preg_match('/^(?:(\d{1,2}):)?(\d{1,3}):([0-5]\d)$/', $value, $m)) {
            return ((int) $m[1]) * 3600 + ((int) $m[2]) * 60 + (int) $m[3];
        }

        return null;
    }
}
