<?php

namespace App\Services\TelegramChannel;

use Carbon\CarbonImmutable;

/**
 * Kanal postini qayerga joylashni hal qiladi: yangiliklar, taqvim yoki o'tkazib yuborish.
 *
 * Ustuvorlik tartibi:
 *   1. Boshqaruv hashtag'i: #saytga_emas → o'tkazib yuboriladi; #taqvim/#tadbir → taqvim; #yangilik → yangilik.
 *   2. Hashtag bo'lmasa: matnda tadbir so'zi VA yaqin kelajakdagi aniq sana bo'lsa → taqvim.
 *      (masalan: "15-dekabr soat 10:00 da ota-onalar yig'ilishi bo'lib o'tadi")
 *   3. Qolgan hammasi → yangilik.
 * Admin panelda har bir postni boshqa turga qo'lda o'tkazish mumkin.
 */
class ChannelPostClassifier
{
    /** Tadbirni bildiruvchi so'z o'zaklari (kichik harfda). */
    private const EVENT_WORDS = [
        // o'zbek
        "bo'lib o'tadi", "o'tkaziladi", 'tashkil etiladi', 'boshlanadi', 'taklif etamiz', 'taklif qilamiz',
        'tadbir', 'majlis', "yig'ilish", 'imtihon', 'olimpiada', 'tanlov', 'musobaqa', 'marosim', 'bayram',
        'konsert', 'uchrashuv', 'seminar', 'trening', "ochiq eshik", "ta'til", 'dars bo\'lmaydi', 'darslar bo\'lmaydi',
        "qo'ng'iroq", 'ekskursiya', 'sayohat', 'festival', 'shanbalik', 'hashar',
        // kirill o'zbek
        'бўлиб ўтади', 'ўтказилади', 'тадбир', 'мажлис', 'йиғилиш', 'имтиҳон', 'олимпиада', 'танлов', 'байрам',
        // rus
        'состоится', 'пройдет', 'пройдёт', 'мероприятие', 'собрание', 'экзамен', 'конкурс', 'праздник', 'приглашаем',
        'каникул', 'концерт', 'встреча', 'олимпиада',
    ];

    public function __construct(private readonly EventDateParser $dates)
    {
    }

    /**
     * @return array{kind: string, reason: string, date: ?CarbonImmutable, time: ?string}
     */
    public function classify(string $text, CarbonImmutable $postedAt, bool $detectCalendar = true): array
    {
        $tag = ChannelText::controlTag($text);
        $parsed = $this->dates->parse($text, $postedAt);

        if ($tag === 'skip') {
            return ['kind' => 'skip', 'reason' => '#saytga_emas hashtag', 'date' => null, 'time' => null];
        }

        if ($tag === 'calendar') {
            // Sana yozilmagan bo'lsa ham taqvimga — post sanasi bilan.
            return [
                'kind' => 'calendar',
                'reason' => '#taqvim hashtag',
                'date' => $parsed['date'] ?? $postedAt->startOfDay(),
                'time' => $parsed['time'] ?? $this->dates->parseTime($text),
            ];
        }

        if ($tag === 'news') {
            return ['kind' => 'news', 'reason' => '#yangilik hashtag', 'date' => null, 'time' => null];
        }

        if ($detectCalendar && $parsed !== null && $this->hasEventWord($text)) {
            $date = $parsed['date'];
            $inWindow = $date->gte($postedAt->startOfDay()) && $date->lte($postedAt->addYear());

            if ($inWindow) {
                return [
                    'kind' => 'calendar',
                    'reason' => "sana ({$parsed['matched']}) va tadbir so'zi topildi",
                    'date' => $date,
                    'time' => $parsed['time'],
                ];
            }
        }

        return ['kind' => 'news', 'reason' => 'oddiy post', 'date' => null, 'time' => null];
    }

    private function hasEventWord(string $text): bool
    {
        $lower = str_replace(['ʻ', 'ʼ', '’', '‘', '`'], "'", mb_strtolower($text));

        foreach (self::EVENT_WORDS as $word) {
            if (str_contains($lower, $word)) {
                return true;
            }
        }

        return false;
    }
}
