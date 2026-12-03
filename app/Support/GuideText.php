<?php

namespace App\Support;

/**
 * Qo'llanma izohini xavfsiz HTML ga aylantiradi.
 * Qo'llab-quvvatlanadi: bo'sh qator — yangi xatboshi, "1. ..." — raqamli qadamlar,
 * "- ..." — ro'yxat, http(s) havolalar. Boshqa barcha HTML ekranlanadi.
 */
final class GuideText
{
    public static function toHtml(?string $text): string
    {
        $text = trim((string) $text);
        if ($text === '') {
            return '';
        }

        $html = [];
        $paragraph = [];
        $listType = null;
        $listItems = [];

        $flushParagraph = function () use (&$paragraph, &$html): void {
            if ($paragraph !== []) {
                $html[] = '<p>'.implode('<br>', $paragraph).'</p>';
                $paragraph = [];
            }
        };

        $flushList = function () use (&$listType, &$listItems, &$html): void {
            if ($listType !== null && $listItems !== []) {
                $class = $listType === 'ol' ? ' class="guide-steps"' : '';
                $html[] = "<{$listType}{$class}>".implode('', array_map(
                    fn (string $item) => '<li>'.$item.'</li>',
                    $listItems
                ))."</{$listType}>";
            }
            $listType = null;
            $listItems = [];
        };

        foreach (preg_split('/\R/u', $text) ?: [] as $rawLine) {
            $line = trim($rawLine);

            if ($line === '') {
                $flushParagraph();
                $flushList();
                continue;
            }

            if (preg_match('/^\d{1,3}[.)]\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                if ($listType !== 'ol') {
                    $flushList();
                    $listType = 'ol';
                }
                $listItems[] = self::inline($m[1]);
                continue;
            }

            if (preg_match('/^[-*•]\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                if ($listType !== 'ul') {
                    $flushList();
                    $listType = 'ul';
                }
                $listItems[] = self::inline($m[1]);
                continue;
            }

            $flushList();
            $paragraph[] = self::inline($line);
        }

        $flushParagraph();
        $flushList();

        return implode("\n", $html);
    }

    /** Matndan oddiy (HTML siz) qisqa parcha — qidiruv va AI uchun. */
    public static function plain(?string $text, int $limit = 600): string
    {
        $text = preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '';

        return mb_strimwidth(trim($text), 0, $limit, '…');
    }

    private static function inline(string $text): string
    {
        $escaped = e($text);

        // **qalin**
        $escaped = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $escaped) ?? $escaped;

        // Havolalar (allaqachon ekranlangan matnda)
        return preg_replace_callback(
            '~\bhttps?://[^\s<]+~iu',
            static function (array $m): string {
                $url = rtrim($m[0], '.,);:!?');
                $tail = substr($m[0], strlen($url));

                return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer nofollow">'.$url.'</a>'.$tail;
            },
            $escaped
        ) ?? $escaped;
    }
}
