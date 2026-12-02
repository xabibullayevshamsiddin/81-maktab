<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF obyektlari va kontent oqimlari uchun tokenizator.
 *
 * Qiymatlar PHP ko'rinishida qaytariladi:
 *  - nom (/Font)        => string ("Font")
 *  - satr ((..) / <..>) => PdfString
 *  - havola (12 0 R)    => PdfRef
 *  - lug'at (<< >>)     => assoc array
 *  - massiv ([ ])       => list array
 *  - son, true/false, null
 *  - operator (kontentda) => PdfOperator
 */
final class PdfLexer
{
    public int $pos;

    private int $len;

    public function __construct(public readonly string $data, int $offset = 0)
    {
        $this->pos = $offset;
        $this->len = strlen($data);
    }

    public function eof(): bool
    {
        $this->skipWhitespace();

        return $this->pos >= $this->len;
    }

    public function skipWhitespace(): void
    {
        while ($this->pos < $this->len) {
            $c = $this->data[$this->pos];
            if ($c === ' ' || $c === "\n" || $c === "\r" || $c === "\t" || $c === "\f" || $c === "\0") {
                $this->pos++;

                continue;
            }
            if ($c === '%') {
                while ($this->pos < $this->len && $this->data[$this->pos] !== "\n" && $this->data[$this->pos] !== "\r") {
                    $this->pos++;
                }

                continue;
            }
            break;
        }
    }

    /**
     * Keyingi qiymatni o'qiydi. $objectMode = true bo'lsa "N G R" havolalari taniladi.
     *
     * @return mixed qiymat yoki PdfOperator; oxiriga yetilsa null va pos = len
     */
    public function readValue(bool $objectMode = true, int $depth = 0): mixed
    {
        $this->skipWhitespace();
        if ($this->pos >= $this->len || $depth > 64) {
            $this->pos = $this->len;

            return null;
        }

        $c = $this->data[$this->pos];

        if ($c === '/') {
            return $this->readName();
        }

        if ($c === '(') {
            return new PdfString($this->readLiteralString());
        }

        if ($c === '<') {
            if (($this->data[$this->pos + 1] ?? '') === '<') {
                $this->pos += 2;

                return $this->readDictBody($objectMode, $depth);
            }

            return new PdfString($this->readHexString(), true);
        }

        if ($c === '[') {
            $this->pos++;
            $items = [];
            while (true) {
                $this->skipWhitespace();
                if ($this->pos >= $this->len) {
                    break;
                }
                if ($this->data[$this->pos] === ']') {
                    $this->pos++;
                    break;
                }
                $before = $this->pos;
                $value = $this->readValue($objectMode, $depth + 1);
                if ($this->pos === $before) {
                    $this->pos++;
                }
                if ($value instanceof PdfOperator) {
                    // Massiv ichida operator bo'lmaydi — buzilgan fayl, to'xtatamiz.
                    break;
                }
                $items[] = $value;
            }

            return $items;
        }

        if ($c === ']' || $c === '>' || $c === ')' || $c === '{' || $c === '}') {
            $this->pos++;

            return new PdfOperator($c);
        }

        if ($c === '+' || $c === '-' || $c === '.' || ($c >= '0' && $c <= '9')) {
            $number = $this->readNumber();

            if ($objectMode && is_int($number) && $number >= 0) {
                $save = $this->pos;
                $this->skipWhitespace();
                if (preg_match('/\G(\d+)\s+R(?![A-Za-z0-9])/', $this->data, $m, 0, $this->pos)) {
                    $this->pos += strlen($m[0]);

                    return new PdfRef($number, (int) $m[1]);
                }
                $this->pos = $save;
            }

            return $number;
        }

        $word = $this->readKeyword();
        if ($word === '') {
            $this->pos++;

            return new PdfOperator($c);
        }

        return match ($word) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => new PdfOperator($word),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function readDictBody(bool $objectMode, int $depth): array
    {
        $dict = [];
        while (true) {
            $this->skipWhitespace();
            if ($this->pos >= $this->len) {
                break;
            }
            if ($this->data[$this->pos] === '>' && ($this->data[$this->pos + 1] ?? '') === '>') {
                $this->pos += 2;
                break;
            }
            if ($this->data[$this->pos] !== '/') {
                // Kutilmagan token — o'tkazib yuboramiz.
                $before = $this->pos;
                $this->readValue($objectMode, $depth + 1);
                if ($this->pos === $before) {
                    $this->pos++;
                }

                continue;
            }
            $key = $this->readName();
            $value = $this->readValue($objectMode, $depth + 1);
            if ($value instanceof PdfOperator) {
                continue;
            }
            $dict[$key] = $value;
        }

        return $dict;
    }

    private function readName(): string
    {
        $this->pos++; // '/'
        $start = $this->pos;
        while ($this->pos < $this->len && ! $this->isDelimiterOrSpace($this->data[$this->pos])) {
            $this->pos++;
        }
        $raw = substr($this->data, $start, $this->pos - $start);

        if (str_contains($raw, '#')) {
            $raw = (string) preg_replace_callback('/#([0-9A-Fa-f]{2})/', static fn ($m) => chr(hexdec($m[1])), $raw);
        }

        return $raw;
    }

    private function readNumber(): int|float
    {
        if (! preg_match('/\G[+-]?(?:\d+\.?\d*|\.\d+)/', $this->data, $m, 0, $this->pos)) {
            $this->pos++;

            return 0;
        }
        $this->pos += strlen($m[0]);
        $text = $m[0];

        return (str_contains($text, '.')) ? (float) $text : (int) $text;
    }

    private function readKeyword(): string
    {
        $start = $this->pos;
        while ($this->pos < $this->len && ! $this->isDelimiterOrSpace($this->data[$this->pos])) {
            $this->pos++;
        }

        return substr($this->data, $start, $this->pos - $start);
    }

    private function readLiteralString(): string
    {
        $this->pos++; // '('
        $depth = 1;
        $out = '';
        while ($this->pos < $this->len) {
            $c = $this->data[$this->pos++];
            if ($c === '\\') {
                $n = $this->data[$this->pos++] ?? '';
                switch ($n) {
                    case 'n': $out .= "\n"; break;
                    case 'r': $out .= "\r"; break;
                    case 't': $out .= "\t"; break;
                    case 'b': $out .= "\x08"; break;
                    case 'f': $out .= "\f"; break;
                    case '(': case ')': case '\\': $out .= $n; break;
                    case "\r":
                        if (($this->data[$this->pos] ?? '') === "\n") {
                            $this->pos++;
                        }
                        break;
                    case "\n":
                        break;
                    default:
                        if ($n >= '0' && $n <= '7') {
                            $oct = $n;
                            for ($i = 0; $i < 2; $i++) {
                                $d = $this->data[$this->pos] ?? '';
                                if ($d >= '0' && $d <= '7') {
                                    $oct .= $d;
                                    $this->pos++;
                                } else {
                                    break;
                                }
                            }
                            $out .= chr(octdec($oct) & 0xFF);
                        } else {
                            $out .= $n;
                        }
                }

                continue;
            }
            if ($c === '(') {
                $depth++;
            } elseif ($c === ')') {
                $depth--;
                if ($depth === 0) {
                    break;
                }
            }
            $out .= $c;
        }

        return $out;
    }

    private function readHexString(): string
    {
        $this->pos++; // '<'
        $end = strpos($this->data, '>', $this->pos);
        if ($end === false) {
            $end = $this->len;
        }
        $hex = (string) preg_replace('/[^0-9A-Fa-f]/', '', substr($this->data, $this->pos, $end - $this->pos));
        $this->pos = min($this->len, $end + 1);
        if (strlen($hex) % 2 === 1) {
            $hex .= '0';
        }

        return $hex === '' ? '' : (string) hex2bin($hex);
    }

    private function isDelimiterOrSpace(string $c): bool
    {
        return str_contains(" \n\r\t\f\0()<>[]{}/%", $c);
    }
}
