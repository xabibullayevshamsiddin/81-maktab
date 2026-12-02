<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Imtihon savol/javob matnini xavfsiz chiqarish.
 *
 * render_exam_rich_text() jadval teglarini olib tashlaydi; fayldan import qilingan savollarda
 * esa jadvallar bo'ladi. Jadvalli matn DOM asosidagi oq ro'yxat (sanitize_exam_rich_text) orqali
 * tozalanadi, qolgan hollarda mavjud render_exam_rich_text() ishlatiladi.
 */
class ExamRichText
{
    public static function render(?string $value): HtmlString
    {
        $value = trim((string) $value);
        if ($value === '') {
            return new HtmlString('');
        }

        if (preg_match('/<table\b/i', $value) !== 1) {
            return render_exam_rich_text($value);
        }

        $clean = sanitize_exam_rich_text($value);

        // Tor ekranlarda jadval gorizontal aylantirilsin.
        $clean = (string) preg_replace('/<table\b/i', '<div class="exam-rich-table"><table', $clean);
        $clean = (string) preg_replace('#</table>#i', '</table></div>', $clean);

        return new HtmlString($clean);
    }

    /**
     * Qidiruv, takroriylikni aniqlash va solishtirish uchun oddiy matn.
     */
    public static function plain(?string $value): string
    {
        $value = (string) preg_replace('#<(br|/p|/tr|/li|/div)\b[^>]*>#i', "\n", (string) $value);
        $value = (string) preg_replace('#</t[dh]>#i', ' ', $value);
        $value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = (string) preg_replace('/[ \t\x{00A0}]+/u', ' ', $value);
        $value = (string) preg_replace('/\n\s*\n+/u', "\n", $value);

        return trim($value);
    }
}
