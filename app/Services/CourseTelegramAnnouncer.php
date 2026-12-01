<?php

namespace App\Services;

use App\Jobs\SendTelegramBroadcast;
use App\Models\Course;

/**
 * Kurs saytda e'lon qilinganda barcha Telegram ulangan foydalanuvchilarga xabar yuboradi.
 *
 * Xabar navbatga "javob yuborilgandan keyin" qo'yiladi, shuning uchun kurs ochgan
 * foydalanuvchi Telegram yuborilishini kutib turmaydi.
 */
class CourseTelegramAnnouncer
{
    public function announce(Course $course): void
    {
        if ($course->status !== Course::STATUS_PUBLISHED) {
            return;
        }

        $course->loadMissing(['teacher', 'creator']);

        // Argumentlar: message, audience, broadcastId, userId, excludeUserId
        SendTelegramBroadcast::dispatchAfterResponse(
            $this->message($course),
            'all',
            null,
            null,
            (int) $course->created_by ?: null,
        );
    }

    /**
     | Xabar matni — ustoz va kurs ma'lumotlari bilan.
     */
    private function message(Course $course): string
    {
        $lines = [
            '🎓 <b>Yangi kurs ochildi!</b>',
            '━━━━━━━━━━━━━━━━━━━━',
            '',
            '👨‍🏫 <b>Ustoz:</b> '.$this->escape($course->instructorName()),
            '📚 <b>Kurs:</b> '.$this->escape(localized_model_value($course, 'title')),
        ];

        $price = localized_model_value($course, 'price');
        if ($price !== '') {
            $lines[] = '💰 <b>Narx:</b> '.$this->escape($price);
        }

        $duration = localized_model_value($course, 'duration');
        if ($duration !== '') {
            $lines[] = '⏳ <b>Davomiyligi:</b> '.$this->escape($duration);
        }

        if ($course->start_date) {
            $lines[] = '🗓 <b>Boshlanish sanasi:</b> '.$course->start_date->format('d.m.Y');
        }

        $lines[] = '';
        $lines[] = 'Batafsil ma\'lumot va kursga yozilish uchun:';
        $lines[] = route('courses.show', $course);

        return implode("\n", $lines);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
