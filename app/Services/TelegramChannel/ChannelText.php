<?php

namespace App\Services\TelegramChannel;

use Illuminate\Support\Str;

/**
 * Telegram xabari matnini sayt uchun tayyorlaydi.
 *
 * - "text_link" (so'z ostiga yashirilgan havola) — "so'z (https://...)" ko'rinishida saqlanadi,
 *   chunki saytda post matni oddiy matn sifatida ko'rsatiladi (HTML emas — XSS xavfi yo'q).
 * - Telegram entity offsetlari UTF-16 birliklarida hisoblanadi (emoji 2 birlik) — shunga mos kesiladi.
 * - Boshqaruv hashtag'lari (#taqvim, #saytga_emas ...) sayt matnidan olib tashlanadi.
 */
class ChannelText
{
    /** Bu hashtag'lar faqat bot uchun buyruq — saytda ko'rinmaydi. */
    public const CONTROL_TAGS = [
        'skip' => ['saytga_emas', 'saytgaemas', 'nosite', 'не_на_сайт'],
        'calendar' => ['taqvim', 'tadbir', 'kalendar', 'calendar', 'тадбир', 'тақвим', 'календарь'],
        'news' => ['yangilik', 'news', 'янгилик', 'новость'],
    ];

    public static function fromMessage(array $message): string
    {
        $text = (string) ($message['text'] ?? $message['caption'] ?? '');
        $entities = $message['entities'] ?? $message['caption_entities'] ?? [];

        return self::applyTextLinks($text, is_array($entities) ? $entities : []);
    }

    /**
     * @param  list<array<string, mixed>>  $entities
     */
    public static function applyTextLinks(string $text, array $entities): string
    {
        $links = array_values(array_filter($entities, fn ($e) => ($e['type'] ?? '') === 'text_link' && filled($e['url'] ?? null)));
        if ($links === [] || $text === '') {
            return $text;
        }

        // Oxiridan boshlab almashtiramiz — oldingi offsetlar buzilmaydi.
        usort($links, fn ($a, $b) => ($b['offset'] ?? 0) <=> ($a['offset'] ?? 0));
        $utf16 = mb_convert_encoding($text, 'UTF-16LE', 'UTF-8');

        foreach ($links as $link) {
            $offset = (int) ($link['offset'] ?? 0);
            $length = (int) ($link['length'] ?? 0);
            $url = (string) $link['url'];
            if (! preg_match('#^(https?|tg)://#i', $url)) {
                continue;
            }

            $anchor = mb_convert_encoding(substr($utf16, $offset * 2, $length * 2), 'UTF-8', 'UTF-16LE');
            if (str_contains($anchor, $url)) {
                continue;
            }

            $replacement = mb_convert_encoding($anchor.' ('.$url.')', 'UTF-16LE', 'UTF-8');
            $utf16 = substr($utf16, 0, $offset * 2).$replacement.substr($utf16, ($offset + $length) * 2);
        }

        return mb_convert_encoding($utf16, 'UTF-8', 'UTF-16LE');
    }

    /** @return list<string> kichik harfdagi hashtag'lar (# siz) */
    public static function hashtags(string $text): array
    {
        preg_match_all('/(?<![\p{L}\p{N}_])#([\p{L}\p{N}_]{2,64})/u', $text, $m);

        return array_values(array_unique(array_map(fn ($t) => mb_strtolower($t), $m[1] ?? [])));
    }

    public static function controlTag(string $text): ?string
    {
        $tags = self::hashtags($text);
        foreach (['skip', 'calendar', 'news'] as $kind) {
            if (array_intersect($tags, self::CONTROL_TAGS[$kind]) !== []) {
                return $kind;
            }
        }

        return null;
    }

    public static function withoutControlTags(string $text): string
    {
        $all = array_merge(...array_values(self::CONTROL_TAGS));
        $pattern = '/(?<![\p{L}\p{N}_])#(?:'.implode('|', array_map(fn ($t) => preg_quote($t, '/'), $all)).')(?![\p{L}\p{N}_])/iu';
        $clean = preg_replace($pattern, '', $text) ?? $text;
        $clean = preg_replace('/[ \t]{2,}/u', ' ', $clean) ?? $clean;
        $clean = preg_replace("/[ \t]+\n/u", "\n", $clean) ?? $clean;
        $clean = preg_replace("/\n{3,}/u", "\n\n", $clean) ?? $clean;

        return trim($clean);
    }

    /**
     * Birinchi mazmunli qator — sarlavha; qolgani — matn.
     *
     * @return array{title: string, body: string}
     */
    public static function splitTitle(string $text, int $maxTitle = 180): array
    {
        $lines = preg_split("/\r?\n/u", trim($text)) ?: [];

        while ($lines !== [] && self::cleanTitle((string) $lines[0]) === '') {
            array_shift($lines);
        }

        if ($lines === []) {
            return ['title' => '', 'body' => ''];
        }

        $first = self::cleanTitle((string) array_shift($lines));
        $body = trim(implode("\n", $lines));

        if (mb_strlen($first) > $maxTitle) {
            // Juda uzun birinchi qator — gap chegarasida kesamiz, to'liq matn esa body'da qoladi.
            $cut = Str::limit($first, $maxTitle, '');
            $sentenceEnd = max(mb_strrpos($cut, '. ') ?: 0, mb_strrpos($cut, '! ') ?: 0, mb_strrpos($cut, '? ') ?: 0);
            $title = $sentenceEnd > 40 ? mb_substr($cut, 0, $sentenceEnd + 1) : rtrim(Str::limit($first, $maxTitle - 1, ''), " ,;:-").'…';

            return ['title' => trim($title), 'body' => trim($first."\n".$body)];
        }

        return ['title' => $first, 'body' => $body];
    }

    public static function cleanTitle(string $line): string
    {
        // Boshidagi/oxiridagi emoji, belgilar va hashtag'larni olib tashlash.
        $line = preg_replace('/(?<![\p{L}\p{N}_])#[\p{L}\p{N}_]+/u', '', $line) ?? $line;
        $line = preg_replace('/^[^\p{L}\p{N}«"(]+/u', '', $line) ?? $line;
        $line = preg_replace('/[^\p{L}\p{N}.!?»")]+$/u', '', $line) ?? $line;
        $line = preg_replace('/\*\*|__/u', '', $line) ?? $line;

        return trim(preg_replace('/\s+/u', ' ', $line) ?? $line);
    }

    public static function excerpt(string $text, int $limit = 220): string
    {
        $flat = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        return Str::limit($flat, $limit);
    }
}
