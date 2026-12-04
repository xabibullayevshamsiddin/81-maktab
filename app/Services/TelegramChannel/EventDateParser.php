<?php

namespace App\Services\TelegramChannel;

use Carbon\CarbonImmutable;

/**
 * Matndan tadbir sanasi va vaqtini topadi (o'zbek lotin/kirill va rus tillarida).
 *
 * Tushunadigan ko'rinishlar:
 *   15-dekabr, 15 dekabrda, dekabr 15, 15-dekabr 2026-yil, 1-sentabr kuni
 *   15.12.2026, 15/12/2026, 15.12, 2026-12-15
 *   15 декабря, 15-декабрь, декабрь 15
 *   bugun, ertaga, indinga / сегодня, завтра, послезавтра
 * Vaqt: "soat 10:00", "10:00 da", "10.30 da", "в 14:30".
 *
 * Yil yozilmagan bo'lsa — xabar sanasiga eng yaqin kelajakdagi sana olinadi
 * (masalan, dekabrda yozilgan "15-yanvar" keyingi yilning 15-yanvari).
 */
class EventDateParser
{
    /** @var array<string, int> */
    private const MONTHS = [
        // o'zbek (lotin)
        'yanvar' => 1, 'fevral' => 2, 'mart' => 3, 'aprel' => 4, 'may' => 5, 'iyun' => 6,
        'iyul' => 7, 'avgust' => 8, 'sentabr' => 9, 'sentyabr' => 9, 'oktabr' => 10, 'oktyabr' => 10,
        'noyabr' => 11, 'dekabr' => 12,
        // o'zbek (kirill) va rus (asos qismi)
        'январ' => 1, 'феврал' => 2, 'март' => 3, 'апрел' => 4, 'май' => 5, 'мая' => 5, 'июн' => 6,
        'июл' => 7, 'август' => 8, 'сентябр' => 9, 'октябр' => 10, 'ноябр' => 11, 'декабр' => 12,
    ];

    /**
     * @return array{date: CarbonImmutable, time: ?string, matched: string}|null
     */
    public function parse(string $text, CarbonImmutable $reference): ?array
    {
        $text = $this->normalize($text);
        $candidates = [];

        $monthPattern = $this->monthAlternation();

        // 2026-12-15
        if (preg_match_all('/\b(20\d{2})-(\d{1,2})-(\d{1,2})\b/u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($m as $hit) {
                $candidates[] = [$hit[0][1], $hit[0][0], (int) $hit[3][0], (int) $hit[2][0], (int) $hit[1][0]];
            }
        }

        // 15.12.2026 / 15/12/2026 / 15.12
        if (preg_match_all('/(?<![\d.:])(\d{1,2})[.\/](\d{1,2})(?:[.\/](20\d{2}|\d{2}))?(?![\d:])/u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($m as $hit) {
                // "10.30 da" kabi vaqtni sana deb olmaslik: soat qismi oldidan "soat"/"в" bo'lsa o'tkazamiz.
                $before = mb_substr(substr($text, 0, $hit[0][1]), -6);
                if (preg_match('/(soat|соат|в)\s*$/u', $before)) {
                    continue;
                }
                $year = isset($hit[3]) && $hit[3][0] !== '' ? (int) $hit[3][0] : null;
                if ($year !== null && $year < 100) {
                    $year += 2000;
                }
                $candidates[] = [$hit[0][1], $hit[0][0], (int) $hit[1][0], (int) $hit[2][0], $year];
            }
        }

        // 15-dekabr(da) [2026(-yil)] / 15 декабря
        if (preg_match_all('/\b(\d{1,2})\s*-?\s*('.$monthPattern.')[\p{L}]*(?:[\s,]+(20\d{2})\s*(?:-?\s*yil\w*|йил\w*|г\.?|года?)?)?/u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($m as $hit) {
                $candidates[] = [$hit[0][1], $hit[0][0], (int) $hit[1][0], $this->monthNumber($hit[2][0]), isset($hit[3]) && $hit[3][0] !== '' ? (int) $hit[3][0] : null];
            }
        }

        // dekabr 15 / декабрь 15
        if (preg_match_all('/\b('.$monthPattern.')[\p{L}]*\s+(\d{1,2})\b(?!\s*[:.]\d)/u', $text, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            foreach ($m as $hit) {
                $candidates[] = [$hit[0][1], $hit[0][0], (int) $hit[2][0], $this->monthNumber($hit[1][0]), null];
            }
        }

        // bugun / ertaga / indinga
        $relative = ['bugun' => 0, 'сегодня' => 0, 'бугун' => 0, 'ertaga' => 1, 'завтра' => 1, 'эртага' => 1, 'indinga' => 2, 'послезавтра' => 2, 'индинга' => 2];
        foreach ($relative as $word => $days) {
            if (preg_match('/(?<!\p{L})'.preg_quote($word, '/').'(?!\p{L})/u', $text, $m, PREG_OFFSET_CAPTURE)) {
                $date = $reference->startOfDay()->addDays($days);
                $candidates[] = [$m[0][1], $m[0][0], (int) $date->day, (int) $date->month, (int) $date->year];
            }
        }

        if ($candidates === []) {
            return null;
        }

        // Matnda birinchi uchragan to'g'ri sana olinadi.
        usort($candidates, fn ($a, $b) => $a[0] <=> $b[0]);

        foreach ($candidates as [$offset, $matched, $day, $month, $year]) {
            $date = $this->resolve($day, $month, $year, $reference);
            if ($date !== null) {
                // Sana deb olingan bo'lak (masalan "18.12") vaqt sifatida qayta o'qilmasin.
                $withoutDate = substr($text, 0, $offset).str_repeat(' ', strlen($matched)).substr($text, $offset + strlen($matched));

                return [
                    'date' => $date,
                    'time' => $this->parseTime($withoutDate),
                    'matched' => trim($matched),
                ];
            }
        }

        return null;
    }

    public function parseTime(string $text): ?string
    {
        $text = $this->normalize($text);

        $patterns = [
            '/(?:soat|соат|в)\s*(\d{1,2})[:.](\d{2})/u',
            '/\b(\d{1,2}):(\d{2})\b/u',
            '/\b(\d{1,2})[.](\d{2})\s*(?:da|дa|да)\b/u',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $hour = (int) $m[1];
                $minute = (int) $m[2];
                if ($hour <= 23 && $minute <= 59) {
                    return sprintf('%02d:%02d', $hour, $minute);
                }
            }
        }

        return null;
    }

    private function resolve(int $day, int $month, ?int $year, CarbonImmutable $reference): ?CarbonImmutable
    {
        if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
            return null;
        }

        $tryYears = $year !== null ? [$year] : [(int) $reference->year, (int) $reference->year + 1];

        foreach ($tryYears as $candidateYear) {
            if (! checkdate($month, $day, $candidateYear)) {
                continue;
            }

            $date = CarbonImmutable::create($candidateYear, $month, $day, 0, 0, 0, $reference->getTimezone());

            // Yil yozilmagan va sana 7 kundan ko'proq o'tib ketgan bo'lsa — keyingi yil.
            if ($year === null && $date->lt($reference->startOfDay()->subDays(7))) {
                continue;
            }

            return $date;
        }

        return null;
    }

    private function monthAlternation(): string
    {
        $keys = array_keys(self::MONTHS);
        usort($keys, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        return implode('|', array_map(fn ($k) => preg_quote($k, '/'), $keys));
    }

    private function monthNumber(string $word): int
    {
        $word = mb_strtolower($word);
        foreach (self::MONTHS as $key => $number) {
            if (str_starts_with($word, $key)) {
                return $number;
            }
        }

        return 0;
    }

    private function normalize(string $text): string
    {
        $text = mb_strtolower($text);
        // o'/g' va turli apostroflarni bir xillashtirish
        $text = str_replace(['ʻ', 'ʼ', '’', '‘', '`', '´'], "'", $text);

        return preg_replace('/\s+/u', ' ', $text) ?? $text;
    }
}
