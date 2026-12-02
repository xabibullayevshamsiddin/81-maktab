<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF shrifti: baytlarni Unicode'ga o'girish (ToUnicode / Encoding) va glif kengliklari.
 */
final class PdfFont
{
    /** @var array<int, string> kod => UTF-8 */
    private array $toUnicode = [];

    /** @var list<array{0: int, 1: int, 2: int}> [bayt soni, past, yuqori] */
    private array $codespaces = [];

    /** @var array<int, float> kod/CID => kenglik (1/1000 em) */
    private array $widths = [];

    private float $defaultWidth = 500.0;

    private bool $composite = false;

    /** @var list<int>|null */
    private ?array $codeSizes = null;

    /** @var array<int, string> bitta baytli kod => UTF-8 (Encoding/Differences) */
    private array $encoding = [];

    public bool $italic = false;

    public bool $bold = false;

    public string $name = '';

    /**
     * @param  array<string, mixed>  $dict
     */
    public function __construct(PdfDocument $document, array $dict)
    {
        $subtype = (string) ($document->resolve($dict['Subtype'] ?? '') ?? '');
        $this->name = (string) ($document->resolve($dict['BaseFont'] ?? '') ?? '');
        $this->composite = $subtype === 'Type0';

        $lower = strtolower($this->name);
        $this->italic = str_contains($lower, 'italic') || str_contains($lower, 'oblique');
        $this->bold = (bool) preg_match('/bold|black|heavy|semibold|demi/', $lower);

        $descriptor = [];
        if ($this->composite) {
            $descendants = $document->resolve($dict['DescendantFonts'] ?? []);
            $cidFont = $document->resolveDict(is_array($descendants) ? ($descendants[0] ?? null) : null);
            $descriptor = $document->resolveDict($cidFont['FontDescriptor'] ?? []);
            $this->defaultWidth = (float) ($document->resolve($cidFont['DW'] ?? 1000) ?? 1000);
            $this->parseCidWidths($document, $document->resolve($cidFont['W'] ?? []));
            $this->codespaces = [[2, 0, 0xFFFF]];
        } else {
            $descriptor = $document->resolveDict($dict['FontDescriptor'] ?? []);
            $first = (int) ($document->resolve($dict['FirstChar'] ?? 0) ?? 0);
            $widths = $document->resolve($dict['Widths'] ?? []);
            if (is_array($widths)) {
                foreach (array_values($widths) as $i => $width) {
                    $this->widths[$first + $i] = (float) $document->resolve($width);
                }
            }
            $missing = (float) ($document->resolve($descriptor['MissingWidth'] ?? 0) ?? 0);
            $this->defaultWidth = $missing > 0 ? $missing : 500.0;
            $this->codespaces = [[1, 0, 0xFF]];
            $this->buildSimpleEncoding($document, $document->resolve($dict['Encoding'] ?? null), $subtype);
        }

        $flags = (int) ($document->resolve($descriptor['Flags'] ?? 0) ?? 0);
        if ($flags & 64) {
            $this->italic = true;
        }
        if ((float) ($document->resolve($descriptor['ItalicAngle'] ?? 0) ?? 0) !== 0.0) {
            $this->italic = true;
        }
        if ((int) ($document->resolve($descriptor['FontWeight'] ?? 0) ?? 0) >= 600) {
            $this->bold = true;
        }

        $toUnicode = $document->resolve($dict['ToUnicode'] ?? null);
        if ($toUnicode instanceof PdfStream) {
            $this->parseCMap($document->decodeStream($toUnicode));
        }
    }

    /**
     * Satr baytlarini glif kodlariga bo'ladi.
     *
     * @return list<array{code: int, text: string, width: float, space: bool}>
     */
    public function decode(string $bytes): array
    {
        $glyphs = [];
        $length = strlen($bytes);
        $i = 0;

        while ($i < $length) {
            [$code, $size] = $this->nextCode($bytes, $i, $length);
            $i += $size;

            $text = $this->toUnicode[$code] ?? null;
            if ($text === null) {
                if ($this->composite) {
                    // Unicode xaritasi yo'q glif (masalan, emoji yoki maxsus belgi) — o'rnini belgilab qo'yamiz.
                    $text = "�";
                } else {
                    $text = $this->encoding[$code] ?? self::winAnsi($code);
                }
            }

            $glyphs[] = [
                'code' => $code,
                'text' => $text,
                'width' => $this->widths[$code] ?? $this->defaultWidth,
                'space' => $size === 1 && $code === 32,
            ];
        }

        return $glyphs;
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function nextCode(string $bytes, int $i, int $length): array
    {
        // Codespace bo'yicha eng qisqa mos keluvchi uzunlik.
        if ($this->codeSizes === null) {
            $sizes = array_values(array_unique(array_column($this->codespaces, 0)));
            sort($sizes);
            $this->codeSizes = $sizes;
        }
        $sizes = $this->codeSizes;

        foreach ($sizes as $size) {
            if ($i + $size > $length) {
                continue;
            }
            $code = 0;
            for ($k = 0; $k < $size; $k++) {
                $code = ($code << 8) | ord($bytes[$i + $k]);
            }
            foreach ($this->codespaces as [$csSize, $low, $high]) {
                if ($csSize === $size && $code >= $low && $code <= $high) {
                    return [$code, $size];
                }
            }
        }

        $size = $this->composite ? min(2, $length - $i) : 1;
        $code = 0;
        for ($k = 0; $k < $size; $k++) {
            $code = ($code << 8) | ord($bytes[$i + $k]);
        }

        return [$code, max(1, $size)];
    }

    private function parseCidWidths(PdfDocument $document, mixed $w): void
    {
        if (! is_array($w)) {
            return;
        }

        $w = array_values($w);
        $count = count($w);
        $i = 0;
        while ($i < $count) {
            $first = (int) $document->resolve($w[$i]);
            $next = $document->resolve($w[$i + 1] ?? null);
            if (is_array($next)) {
                foreach (array_values($next) as $k => $width) {
                    $this->widths[$first + $k] = (float) $document->resolve($width);
                }
                $i += 2;
            } else {
                $last = (int) $next;
                $width = (float) $document->resolve($w[$i + 2] ?? $this->defaultWidth);
                for ($cid = $first; $cid <= $last && $cid - $first < 65536; $cid++) {
                    $this->widths[$cid] = $width;
                }
                $i += 3;
            }
        }
    }

    private function buildSimpleEncoding(PdfDocument $document, mixed $encoding, string $subtype): void
    {
        $differences = [];
        if (is_array($encoding)) {
            $differences = $document->resolve($encoding['Differences'] ?? []);
        }

        if (is_array($differences)) {
            $code = 0;
            foreach ($differences as $item) {
                $item = $document->resolve($item);
                if (is_int($item) || is_float($item)) {
                    $code = (int) $item;
                } elseif (is_string($item)) {
                    $unicode = self::glyphNameToUnicode($item);
                    if ($unicode !== null) {
                        $this->encoding[$code] = $unicode;
                    }
                    $code++;
                }
            }
        }
    }

    private function parseCMap(string $cmap): void
    {
        $codespaces = [];
        if (preg_match_all('/begincodespacerange(.*?)endcodespacerange/s', $cmap, $blocks)) {
            foreach ($blocks[1] as $block) {
                if (preg_match_all('/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>/', $block, $pairs, PREG_SET_ORDER)) {
                    foreach ($pairs as $pair) {
                        $codespaces[] = [intdiv(strlen($pair[1]) + 1, 2), hexdec($pair[1]), hexdec($pair[2])];
                    }
                }
            }
        }
        if ($codespaces !== []) {
            $this->codespaces = $codespaces;
        }

        if (preg_match_all('/beginbfchar(.*?)endbfchar/s', $cmap, $blocks)) {
            foreach ($blocks[1] as $block) {
                if (preg_match_all('/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]*)>/', $block, $pairs, PREG_SET_ORDER)) {
                    foreach ($pairs as $pair) {
                        $this->toUnicode[(int) hexdec($pair[1])] = self::utf16HexToUtf8($pair[2]);
                    }
                }
            }
        }

        if (preg_match_all('/beginbfrange(.*?)endbfrange/s', $cmap, $blocks)) {
            foreach ($blocks[1] as $block) {
                if (! preg_match_all('/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>\s*(<[0-9A-Fa-f]*>|\[[^\]]*\])/', $block, $ranges, PREG_SET_ORDER)) {
                    continue;
                }
                foreach ($ranges as $range) {
                    $low = (int) hexdec($range[1]);
                    $high = (int) hexdec($range[2]);
                    if ($high < $low || $high - $low > 65535) {
                        continue;
                    }
                    if ($range[3][0] === '[') {
                        preg_match_all('/<([0-9A-Fa-f]*)>/', $range[3], $targets);
                        foreach ($targets[1] as $k => $hex) {
                            if ($low + $k > $high) {
                                break;
                            }
                            $this->toUnicode[$low + $k] = self::utf16HexToUtf8($hex);
                        }

                        continue;
                    }

                    $hex = trim($range[3], '<>');
                    $prefix = substr($hex, 0, -4);
                    $base = (int) hexdec(substr($hex, -4) ?: '0');
                    for ($code = $low; $code <= $high; $code++) {
                        $value = $base + ($code - $low);
                        $this->toUnicode[$code] = self::utf16HexToUtf8($prefix.str_pad(dechex($value & 0xFFFF), 4, '0', STR_PAD_LEFT));
                    }
                }
            }
        }
    }

    private static function utf16HexToUtf8(string $hex): string
    {
        if ($hex === '') {
            return '';
        }
        if (strlen($hex) % 4 !== 0) {
            $hex = str_pad($hex, (int) (ceil(strlen($hex) / 4) * 4), '0', STR_PAD_LEFT);
        }
        $binary = (string) hex2bin($hex);
        $text = @mb_convert_encoding($binary, 'UTF-8', 'UTF-16BE');

        return is_string($text) ? str_replace("\0", '', $text) : '';
    }

    public static function winAnsi(int $code): string
    {
        static $special = [
            0x80 => '€', 0x82 => '‚', 0x83 => 'ƒ', 0x84 => '„', 0x85 => '…', 0x86 => '†', 0x87 => '‡',
            0x88 => 'ˆ', 0x89 => '‰', 0x8A => 'Š', 0x8B => '‹', 0x8C => 'Œ', 0x8E => 'Ž',
            0x91 => '‘', 0x92 => '’', 0x93 => '“', 0x94 => '”', 0x95 => '•', 0x96 => '–', 0x97 => '—',
            0x98 => '˜', 0x99 => '™', 0x9A => 'š', 0x9B => '›', 0x9C => 'œ', 0x9E => 'ž', 0x9F => 'Ÿ',
        ];

        if ($code < 32) {
            return $code === 9 ? ' ' : '';
        }
        if ($code < 128) {
            return chr($code);
        }
        if (isset($special[$code])) {
            return $special[$code];
        }
        if ($code >= 0xA0 && $code <= 0xFF) {
            return mb_chr($code, 'UTF-8');
        }

        return '';
    }

    public static function glyphNameToUnicode(string $name): ?string
    {
        static $names = [
            'space' => ' ', 'exclam' => '!', 'quotedbl' => '"', 'numbersign' => '#', 'dollar' => '$', 'percent' => '%',
            'ampersand' => '&', 'quotesingle' => "'", 'quoteright' => '’', 'quoteleft' => '‘', 'parenleft' => '(',
            'parenright' => ')', 'asterisk' => '*', 'plus' => '+', 'comma' => ',', 'hyphen' => '-', 'minus' => '−',
            'period' => '.', 'slash' => '/', 'colon' => ':', 'semicolon' => ';', 'less' => '<', 'equal' => '=',
            'greater' => '>', 'question' => '?', 'at' => '@', 'bracketleft' => '[', 'backslash' => '\\',
            'bracketright' => ']', 'asciicircum' => '^', 'underscore' => '_', 'grave' => '`', 'braceleft' => '{',
            'bar' => '|', 'braceright' => '}', 'asciitilde' => '~', 'endash' => '–', 'emdash' => '—',
            'quotedblleft' => '“', 'quotedblright' => '”', 'quotesinglbase' => '‚', 'quotedblbase' => '„',
            'bullet' => '•', 'ellipsis' => '…', 'degree' => '°', 'plusminus' => '±', 'multiply' => '×',
            'divide' => '÷', 'mu' => 'µ', 'paragraph' => '¶', 'section' => '§', 'copyright' => '©',
            'registered' => '®', 'guillemotleft' => '«', 'guillemotright' => '»', 'sterling' => '£',
            'onehalf' => '½', 'onequarter' => '¼', 'threequarters' => '¾', 'twosuperior' => '²',
            'threesuperior' => '³', 'onesuperior' => '¹', 'nbspace' => ' ', 'periodcentered' => '·',
            'zero' => '0', 'one' => '1', 'two' => '2', 'three' => '3', 'four' => '4', 'five' => '5', 'six' => '6',
            'seven' => '7', 'eight' => '8', 'nine' => '9', 'fi' => 'fi', 'fl' => 'fl', 'radical' => '√',
            'infinity' => '∞', 'lessequal' => '≤', 'greaterequal' => '≥', 'notequal' => '≠', 'approxequal' => '≈',
            'pi' => 'π', 'alpha' => 'α', 'beta' => 'β', 'gamma' => 'γ', 'delta' => 'δ', 'Delta' => 'Δ',
            'Omega' => 'Ω', 'sigma' => 'σ', 'Sigma' => 'Σ', 'lambda' => 'λ', 'theta' => 'θ', 'phi' => 'φ',
        ];

        if (isset($names[$name])) {
            return $names[$name];
        }
        if (preg_match('/^[A-Za-z]$/', $name)) {
            return $name;
        }
        if (preg_match('/^uni([0-9A-Fa-f]{4})+$/', $name)) {
            $hex = substr($name, 3);
            $out = '';
            foreach (str_split($hex, 4) as $chunk) {
                $out .= mb_chr((int) hexdec($chunk), 'UTF-8');
            }

            return $out;
        }
        if (preg_match('/^u([0-9A-Fa-f]{4,6})$/', $name, $m)) {
            return mb_chr((int) hexdec($m[1]), 'UTF-8') ?: null;
        }
        if (preg_match('/^afii(100\d\d)$/', $name, $m)) {
            // Kirill (Adobe afii10017..afii10097) — asosiy harflar.
            $n = (int) $m[1];
            if ($n >= 10017 && $n <= 10022) {
                return mb_chr(0x0410 + ($n - 10017), 'UTF-8');
            }
            if ($n === 10023) {
                return 'Ё';
            }
            if ($n >= 10024 && $n <= 10049) {
                return mb_chr(0x0416 + ($n - 10024), 'UTF-8');
            }
            if ($n >= 10065 && $n <= 10070) {
                return mb_chr(0x0430 + ($n - 10065), 'UTF-8');
            }
            if ($n === 10071) {
                return 'ё';
            }
            if ($n >= 10072 && $n <= 10097) {
                return mb_chr(0x0436 + ($n - 10072), 'UTF-8');
            }
        }

        return null;
    }
}
