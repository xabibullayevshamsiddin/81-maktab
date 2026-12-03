<?php

namespace App\Support;

/**
 * Qo'llanma video fayli uchun amaldagi yuklash chegarasi:
 * config('guides.max_video_mb') va PHP (upload_max_filesize, post_max_size) ning eng kichigi.
 */
final class GuideVideoLimit
{
    public static function maxBytes(): int
    {
        $limits = [max(1, (int) config('guides.max_video_mb', 64)) * 1024 * 1024];

        foreach (['upload_max_filesize', 'post_max_size'] as $key) {
            $bytes = self::iniBytes((string) ini_get($key));
            if ($bytes > 0) {
                $limits[] = $bytes;
            }
        }

        return min($limits);
    }

    public static function maxMb(): int
    {
        return max(1, (int) floor(self::maxBytes() / (1024 * 1024)));
    }

    public static function maxKilobytes(): int
    {
        return max(1, intdiv(self::maxBytes(), 1024));
    }

    /** "64M" → baytlar; "0" yoki bo'sh → 0 (cheklanmagan). */
    public static function iniBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '' || $value === '0' || $value === '-1') {
            return 0;
        }

        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        return (int) match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
