<?php

namespace App\Services\ExamImport;

/**
 * Fayldan ajratilgan hujjat: o'qish tartibidagi bloklar (matn qatori, jadval, rasm) va rasmlar.
 *
 * Blok:
 *  - text:  ['type' => 'text', 'plain' => string, 'rich' => html, 'cells' => list|null, 'gap_before' => bool,
 *            'bold' => bool, 'marked' => bool]
 *  - table: ['type' => 'table', 'plain' => string, 'html' => html, 'rows' => list<list<array{plain, rich}>>]
 *  - image: ['type' => 'image', 'image_index' => int|null]
 */
final class ExtractedDocument
{
    /**
     * @param  list<array<string, mixed>>  $blocks
     * @param  list<array{data: string, ext: string, width?: int, height?: int}>  $images
     * @param  list<string>  $warnings
     */
    public function __construct(
        public readonly string $sourceType,
        public array $blocks = [],
        public array $images = [],
        public readonly int $pageCount = 0,
        public readonly ?string $binary = null,
        public readonly ?string $mime = null,
        public array $warnings = [],
        public readonly string $fileName = '',
    ) {}

    public function plainText(): string
    {
        $lines = [];
        foreach ($this->blocks as $block) {
            if (($block['gap_before'] ?? false) && $lines !== []) {
                $lines[] = '';
            }
            $lines[] = match ($block['type']) {
                'image' => '[RASM]',
                default => (string) ($block['plain'] ?? ''),
            };
        }

        return trim(implode("\n", $lines));
    }

    /**
     * Matn qatlami yetarlimi (skan/rasm emasmi)?
     */
    public function hasUsableText(): bool
    {
        $text = $this->plainText();
        $letters = preg_match_all('/\pL/u', $text);
        $unknown = substr_count($text, "\u{FFFD}");

        // Word/TXT — har doim matnli; PDF'da esa juda kam matn yoki ko'p "?" belgilar skanni bildiradi.
        $minimum = in_array($this->sourceType, ['txt', 'docx'], true) ? 1 : 15;

        return $letters >= $minimum && $unknown < max(5, $letters * 0.05);
    }

    /**
     * AI'ga yuboriladigan matn: formatlash (i/b/sup/sub), jadvallar (HTML) va rasm o'rinlari saqlanadi,
     * shaxsiy ma'lumotga o'xshash qismlar (email, telefon, uzun ID raqamlar, havolalar) olib tashlanadi.
     */
    public function aiText(): string
    {
        $lines = [];
        $imageNumber = 0;
        foreach ($this->blocks as $block) {
            if (($block['gap_before'] ?? false) && $lines !== []) {
                $lines[] = '';
            }
            $lines[] = match ($block['type']) {
                'image' => '[RASM '.(++$imageNumber).']',
                'table' => (string) ($block['html'] ?? ''),
                default => (string) ($block['rich'] ?? htmlspecialchars((string) ($block['plain'] ?? ''), ENT_QUOTES, 'UTF-8')),
            };
        }

        return self::scrubPersonalData(trim(implode("\n", $lines)));
    }

    public static function scrubPersonalData(string $text): string
    {
        $text = (string) preg_replace('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/iu', '[email]', $text);
        $text = (string) preg_replace('#\bhttps?://\S+#iu', '[havola]', $text);
        $text = (string) preg_replace('/(?<!\d)\+?998[\s\-()]*\d{2}[\s\-()]*\d{3}[\s\-]*\d{2}[\s\-]*\d{2}(?!\d)/u', '[telefon]', $text);
        // Uzun raqamli identifikatorlar (masalan, eMaktab foydalanuvchi ID suv belgisi).
        $text = (string) preg_replace('/(?<![\d.,])\d{9,}(?![\d.,])/u', '[id]', $text);

        return $text;
    }
}
