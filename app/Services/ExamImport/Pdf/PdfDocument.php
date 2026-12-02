<?php

namespace App\Services\ExamImport\Pdf;

use RuntimeException;

/**
 * Yengil, sof PHP'dagi PDF o'quvchi (faqat matn ajratish uchun).
 *
 * Xref jadvaliga tayanmaydi: fayldagi barcha "N G obj" lar skanerlanadi (buzilgan xref'larga chidamli),
 * obyekt oqimlari (ObjStm) indekslanadi, bo'sh parolli shifrlash yechiladi.
 */
final class PdfDocument
{
    private const MAX_DECODED_BYTES = 64 * 1024 * 1024;

    /** @var array<int, int> obyekt raqami => fayldagi ofset */
    private array $offsets = [];

    /** @var array<int, array{0: int, 1: int}> obyekt raqami => [ObjStm raqami, indeks] */
    private array $inStream = [];

    /** @var array<int, mixed> */
    private array $cache = [];

    /** @var array<int, array<int, mixed>> ObjStm raqami => [indeks => qiymat] */
    private array $streamObjects = [];

    /** @var array<string, mixed> */
    private array $trailer = [];

    private ?PdfCrypt $crypt = null;

    private int $encryptObjectNumber = -1;

    public function __construct(private readonly string $data)
    {
        if (! str_starts_with(ltrim(substr($data, 0, 1024)), '%PDF') && ! str_contains(substr($data, 0, 1024), '%PDF')) {
            throw new RuntimeException('Fayl PDF emas.');
        }

        $this->scanObjects();
        $this->readTrailer();
        $this->setupEncryption();
        $this->indexObjectStreams();
    }

    public function isEncrypted(): bool
    {
        return $this->crypt !== null;
    }

    public function canDecrypt(): bool
    {
        return $this->crypt === null || $this->crypt->usable();
    }

    /**
     * Havolani yechadi (PdfRef bo'lsa obyektni yuklaydi).
     */
    public function resolve(mixed $value, int $depth = 0): mixed
    {
        while ($value instanceof PdfRef && $depth < 32) {
            $value = $this->getObject($value->num);
            $depth++;
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function resolveDict(mixed $value): array
    {
        $value = $this->resolve($value);
        if ($value instanceof PdfStream) {
            return $value->dict;
        }

        return is_array($value) ? $value : [];
    }

    public function getObject(int $num): mixed
    {
        if (array_key_exists($num, $this->cache)) {
            return $this->cache[$num];
        }

        // Rekursiv havolalardan himoya.
        $this->cache[$num] = null;
        $value = null;

        if (isset($this->offsets[$num])) {
            $value = $this->parseObjectAt($this->offsets[$num], $num);
        } elseif (isset($this->inStream[$num])) {
            [$streamNum, $index] = $this->inStream[$num];
            $value = $this->loadStreamObjects($streamNum)[$index] ?? null;
        }

        return $this->cache[$num] = $value;
    }

    /**
     * Oqimni shifrdan yechib, filtrlarini qo'llaydi.
     */
    public function decodeStream(PdfStream $stream): string
    {
        $data = $stream->raw;
        $type = $stream->dict['Type'] ?? null;

        if ($this->crypt !== null && $type !== 'XRef' && $stream->num !== $this->encryptObjectNumber) {
            $data = $this->crypt->decryptStream($data, $stream->num, $stream->gen);
        }

        $filters = $this->resolve($stream->dict['Filter'] ?? []);
        $filters = is_array($filters) ? $filters : [$filters];
        $params = $this->resolve($stream->dict['DecodeParms'] ?? []);
        $params = is_array($params) && array_is_list($params) ? $params : [$params];

        foreach (array_values($filters) as $index => $filter) {
            $filter = (string) $this->resolve($filter);
            $param = $this->resolveDict($params[$index] ?? []);

            $data = match ($filter) {
                'FlateDecode', 'Fl' => $this->applyPredictor($this->inflate($data), $param),
                'ASCIIHexDecode', 'AHx' => $this->asciiHex($data),
                'ASCII85Decode', 'A85' => $this->ascii85($data),
                'LZWDecode', 'LZW' => $this->applyPredictor($this->lzw($data), $param),
                'RunLengthDecode', 'RL' => $this->runLength($data),
                // Rasm filtrlari: ma'lumot o'zgarishsiz qaytariladi (JPEG va h.k.).
                default => $data,
            };

            if (in_array($filter, ['DCTDecode', 'DCT', 'JPXDecode', 'CCITTFaxDecode', 'JBIG2Decode'], true)) {
                break;
            }
        }

        return $data;
    }

    /**
     * Sahifalar ro'yxati (tartib bilan), Resources meros qilib olinadi.
     *
     * @return list<array{dict: array<string, mixed>, resources: array<string, mixed>, box: array{0: float, 1: float, 2: float, 3: float}}>
     */
    public function pages(): array
    {
        $root = $this->resolveDict($this->trailer['Root'] ?? null);
        $pagesRoot = $root['Pages'] ?? null;

        $pages = [];
        if ($pagesRoot !== null) {
            $this->walkPages($pagesRoot, [], [0, 0, 612, 792], $pages, 0, []);
        }

        if ($pages === []) {
            // Katalog buzilgan bo'lsa: /Type /Page obyektlarini to'g'ridan-to'g'ri yig'amiz.
            foreach (array_keys($this->offsets + $this->inStream) as $num) {
                $dict = $this->resolveDict(new PdfRef($num));
                if (($dict['Type'] ?? null) === 'Page') {
                    $pages[] = [
                        'dict' => $dict,
                        'resources' => $this->resolveDict($dict['Resources'] ?? []),
                        'box' => $this->box($dict['MediaBox'] ?? null, [0, 0, 612, 792]),
                    ];
                }
            }
        }

        return $pages;
    }

    /**
     * Sahifaning barcha kontent oqimlarini birlashtirib qaytaradi.
     *
     * @param  array<string, mixed>  $page
     */
    public function pageContent(array $page): string
    {
        $contents = $this->resolve($page['Contents'] ?? null);
        $parts = [];

        if ($contents instanceof PdfStream) {
            $parts[] = $this->decodeStream($contents);
        } elseif (is_array($contents)) {
            foreach ($contents as $item) {
                $item = $this->resolve($item);
                if ($item instanceof PdfStream) {
                    $parts[] = $this->decodeStream($item);
                }
            }
        }

        return implode("\n", $parts);
    }

    /**
     * @param  list<int>  $visited
     * @param  list<array<string, mixed>>  $pages
     */
    private function walkPages(mixed $node, array $inheritedResources, array $inheritedBox, array &$pages, int $depth, array $visited): void
    {
        if ($depth > 32 || count($pages) > 2000) {
            return;
        }
        if ($node instanceof PdfRef) {
            if (in_array($node->num, $visited, true)) {
                return;
            }
            $visited[] = $node->num;
        }

        $dict = $this->resolveDict($node);
        if ($dict === []) {
            return;
        }

        $resources = isset($dict['Resources']) ? $this->resolveDict($dict['Resources']) : $inheritedResources;
        $box = isset($dict['MediaBox']) ? $this->box($dict['MediaBox'], $inheritedBox) : $inheritedBox;
        $kids = $this->resolve($dict['Kids'] ?? null);

        if (($dict['Type'] ?? null) === 'Pages' || (is_array($kids) && ! isset($dict['Contents']))) {
            foreach (is_array($kids) ? $kids : [] as $kid) {
                $this->walkPages($kid, $resources, $box, $pages, $depth + 1, $visited);
            }

            return;
        }

        $pages[] = ['dict' => $dict, 'resources' => $resources, 'box' => $box];
    }

    /**
     * @return array{0: float, 1: float, 2: float, 3: float}
     */
    private function box(mixed $value, array $fallback): array
    {
        $value = $this->resolve($value);
        if (! is_array($value) || count($value) < 4) {
            return array_map('floatval', $fallback);
        }

        $numbers = array_map(fn ($v) => (float) $this->resolve($v), array_slice(array_values($value), 0, 4));

        return [min($numbers[0], $numbers[2]), min($numbers[1], $numbers[3]), max($numbers[0], $numbers[2]), max($numbers[1], $numbers[3])];
    }

    private function scanObjects(): void
    {
        if (! preg_match_all('/(?<![0-9])(\d{1,7})\s+(\d{1,5})\s+obj\b/', $this->data, $matches, PREG_OFFSET_CAPTURE)) {
            return;
        }

        foreach ($matches[0] as $index => $match) {
            // Keyingi (yangilangan) nusxa avvalgisini almashtiradi.
            $this->offsets[(int) $matches[1][$index][0]] = (int) $match[1];
        }
    }

    private function readTrailer(): void
    {
        $candidates = [];

        if (preg_match_all('/trailer\s*<</', $this->data, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $match) {
                $lexer = new PdfLexer($this->data, (int) $match[1] + 7);
                $dict = $lexer->readValue();
                if (is_array($dict)) {
                    $candidates[] = $dict;
                }
            }
        }

        // PDF 1.5+ xref oqimlari: trailer kalitlari oqim lug'atida.
        foreach ($this->offsets as $num => $offset) {
            $head = substr($this->data, $offset, 600);
            if (! str_contains($head, '/XRef')) {
                continue;
            }
            $object = $this->parseObjectAt($offset, $num);
            if ($object instanceof PdfStream && ($object->dict['Type'] ?? null) === 'XRef') {
                $candidates[] = $object->dict;
            }
        }

        $trailer = [];
        foreach ($candidates as $candidate) {
            foreach (['Root', 'Encrypt', 'ID', 'Info'] as $key) {
                if (isset($candidate[$key])) {
                    $trailer[$key] = $candidate[$key];
                }
            }
        }

        if (! isset($trailer['Root'])) {
            // Oxirgi chora: /Type /Catalog obyektini qidiramiz.
            if (preg_match_all('/(\d+)\s+(\d+)\s+obj\s*<<(?:(?!endobj).){0,400}?\/Type\s*\/Catalog/s', $this->data, $m)) {
                $trailer['Root'] = new PdfRef((int) end($m[1]), 0);
            }
        }

        $this->trailer = $trailer;
    }

    private function setupEncryption(): void
    {
        if (! isset($this->trailer['Encrypt'])) {
            return;
        }

        if ($this->trailer['Encrypt'] instanceof PdfRef) {
            $this->encryptObjectNumber = $this->trailer['Encrypt']->num;
        }

        $encrypt = $this->resolveDict($this->trailer['Encrypt']);
        foreach ($encrypt as $key => $value) {
            $encrypt[$key] = $this->resolve($value);
        }
        if (is_array($encrypt['CF'] ?? null)) {
            foreach ($encrypt['CF'] as $name => $filter) {
                $encrypt['CF'][$name] = $this->resolveDict($filter);
            }
        }

        $ids = $this->resolve($this->trailer['ID'] ?? []);
        $firstId = is_array($ids) && ($ids[0] ?? null) instanceof PdfString ? $ids[0]->bytes : '';

        $this->crypt = new PdfCrypt($encrypt, $firstId);
        // Shifrlash lug'atidagi qiymatlar keshda shifrsiz qoladi; boshqa obyektlarni qayta yuklaymiz.
        $this->cache = [];
    }

    private function indexObjectStreams(): void
    {
        foreach ($this->offsets as $num => $offset) {
            $head = substr($this->data, $offset, 400);
            if (! str_contains($head, '/ObjStm')) {
                continue;
            }

            $object = $this->getObject($num);
            if (! $object instanceof PdfStream || ($object->dict['Type'] ?? null) !== 'ObjStm') {
                continue;
            }

            $decoded = $this->decodeStream($object);
            $count = (int) $this->resolve($object->dict['N'] ?? 0);
            $header = substr($decoded, 0, max(0, (int) $this->resolve($object->dict['First'] ?? 0)));
            if (! preg_match_all('/(\d+)\s+(\d+)/', $header, $pairs)) {
                continue;
            }

            for ($i = 0; $i < min($count, count($pairs[1])); $i++) {
                $objectNum = (int) $pairs[1][$i];
                if (! isset($this->offsets[$objectNum])) {
                    $this->inStream[$objectNum] = [$num, $i];
                }
            }
        }
    }

    /**
     * @return array<int, mixed>
     */
    private function loadStreamObjects(int $streamNum): array
    {
        if (isset($this->streamObjects[$streamNum])) {
            return $this->streamObjects[$streamNum];
        }

        $this->streamObjects[$streamNum] = [];
        $stream = $this->getObject($streamNum);
        if (! $stream instanceof PdfStream) {
            return [];
        }

        $decoded = $this->decodeStream($stream);
        $first = (int) $this->resolve($stream->dict['First'] ?? 0);
        $count = (int) $this->resolve($stream->dict['N'] ?? 0);
        preg_match_all('/(\d+)\s+(\d+)/', substr($decoded, 0, $first), $pairs);

        $objects = [];
        for ($i = 0; $i < min($count, count($pairs[1])); $i++) {
            $lexer = new PdfLexer($decoded, $first + (int) $pairs[2][$i]);
            $objects[$i] = $lexer->readValue();
        }

        return $this->streamObjects[$streamNum] = $objects;
    }

    private function parseObjectAt(int $offset, int $num): mixed
    {
        if (! preg_match('/\G(\d+)\s+(\d+)\s+obj\b/', $this->data, $m, 0, $offset)) {
            return null;
        }

        $gen = (int) $m[2];
        $lexer = new PdfLexer($this->data, $offset + strlen($m[0]));
        $value = $lexer->readValue();

        if (! is_array($value)) {
            return $value instanceof PdfOperator ? null : $value;
        }

        $lexer->skipWhitespace();
        if (substr($this->data, $lexer->pos, 6) !== 'stream') {
            return $value;
        }

        $start = $lexer->pos + 6;
        if (($this->data[$start] ?? '') === "\r") {
            $start++;
        }
        if (($this->data[$start] ?? '') === "\n") {
            $start++;
        }

        $length = $value['Length'] ?? null;
        if ($length instanceof PdfRef) {
            $length = $length->num === $num ? null : $this->getObject($length->num);
        }

        $raw = null;
        if (is_int($length) && $length >= 0 && $start + $length <= strlen($this->data)) {
            $after = substr($this->data, $start + $length, 20);
            if (preg_match('/^\s*endstream/', $after)) {
                $raw = substr($this->data, $start, $length);
            }
        }

        if ($raw === null) {
            $end = strpos($this->data, 'endstream', $start);
            $end = $end === false ? strlen($this->data) : $end;
            $raw = rtrim(substr($this->data, $start, $end - $start), "\r\n");
        }

        return new PdfStream($value, $raw, $num, $gen);
    }

    private function inflate(string $data): string
    {
        if ($data === '') {
            return '';
        }

        $result = @zlib_decode($data, self::MAX_DECODED_BYTES);
        if (is_string($result)) {
            return $result;
        }

        // Kesilgan/buzilgan oqim: qisman ochib olamiz.
        foreach ([ZLIB_ENCODING_DEFLATE, ZLIB_ENCODING_RAW] as $encoding) {
            $context = @inflate_init($encoding);
            if ($context === false) {
                continue;
            }
            $out = '';
            $chunks = str_split($data, 8192);
            foreach ($chunks as $chunk) {
                $part = @inflate_add($context, $chunk, ZLIB_SYNC_FLUSH);
                if ($part === false) {
                    break;
                }
                $out .= $part;
                if (strlen($out) > self::MAX_DECODED_BYTES) {
                    break;
                }
            }
            if ($out !== '') {
                return $out;
            }
        }

        return '';
    }

    /**
     * @param  array<string, mixed>  $params
     */
    private function applyPredictor(string $data, array $params): string
    {
        $predictor = (int) $this->resolve($params['Predictor'] ?? 1);
        if ($predictor < 10 || $data === '') {
            return $data;
        }

        $colors = max(1, (int) $this->resolve($params['Colors'] ?? 1));
        $bits = max(1, (int) $this->resolve($params['BitsPerComponent'] ?? 8));
        $columns = max(1, (int) $this->resolve($params['Columns'] ?? 1));
        $bpp = max(1, intdiv($colors * $bits + 7, 8));
        $rowLength = intdiv($colors * $bits * $columns + 7, 8);

        $out = '';
        $previous = str_repeat("\0", $rowLength);
        $length = strlen($data);
        for ($pos = 0; $pos + 1 <= $length; $pos += $rowLength + 1) {
            $type = ord($data[$pos]);
            $row = substr($data, $pos + 1, $rowLength);
            $row = str_pad($row, $rowLength, "\0");
            $decoded = '';
            for ($i = 0; $i < $rowLength; $i++) {
                $left = $i >= $bpp ? ord($decoded[$i - $bpp]) : 0;
                $up = ord($previous[$i]);
                $upLeft = $i >= $bpp ? ord($previous[$i - $bpp]) : 0;
                $x = ord($row[$i]);
                $value = match ($type) {
                    1 => $x + $left,
                    2 => $x + $up,
                    3 => $x + intdiv($left + $up, 2),
                    4 => $x + $this->paeth($left, $up, $upLeft),
                    default => $x,
                };
                $decoded .= chr($value & 0xFF);
            }
            $out .= $decoded;
            $previous = $decoded;
        }

        return $out;
    }

    private function paeth(int $a, int $b, int $c): int
    {
        $p = $a + $b - $c;
        $pa = abs($p - $a);
        $pb = abs($p - $b);
        $pc = abs($p - $c);

        return ($pa <= $pb && $pa <= $pc) ? $a : ($pb <= $pc ? $b : $c);
    }

    private function asciiHex(string $data): string
    {
        $data = (string) preg_replace('/[^0-9A-Fa-f]/', '', explode('>', $data)[0]);
        if (strlen($data) % 2 === 1) {
            $data .= '0';
        }

        return $data === '' ? '' : (string) hex2bin($data);
    }

    private function ascii85(string $data): string
    {
        $data = (string) preg_replace('/\s+/', '', $data);
        if (str_starts_with($data, '<~')) {
            $data = substr($data, 2);
        }
        $end = strpos($data, '~>');
        if ($end !== false) {
            $data = substr($data, 0, $end);
        }

        $out = '';
        $tuple = [];
        $length = strlen($data);
        for ($i = 0; $i < $length; $i++) {
            $c = $data[$i];
            if ($c === 'z' && $tuple === []) {
                $out .= "\0\0\0\0";

                continue;
            }
            $code = ord($c) - 33;
            if ($code < 0 || $code > 84) {
                continue;
            }
            $tuple[] = $code;
            if (count($tuple) === 5) {
                $value = 0;
                foreach ($tuple as $digit) {
                    $value = $value * 85 + $digit;
                }
                $out .= pack('N', $value & 0xFFFFFFFF);
                $tuple = [];
            }
        }

        if ($tuple !== []) {
            $count = count($tuple);
            $tuple = array_pad($tuple, 5, 84);
            $value = 0;
            foreach ($tuple as $digit) {
                $value = $value * 85 + $digit;
            }
            $out .= substr(pack('N', $value & 0xFFFFFFFF), 0, $count - 1);
        }

        return $out;
    }

    private function runLength(string $data): string
    {
        $out = '';
        $length = strlen($data);
        $i = 0;
        while ($i < $length) {
            $n = ord($data[$i++]);
            if ($n === 128) {
                break;
            }
            if ($n < 128) {
                $out .= substr($data, $i, $n + 1);
                $i += $n + 1;
            } else {
                $out .= str_repeat($data[$i] ?? '', 257 - $n);
                $i++;
            }
        }

        return $out;
    }

    private function lzw(string $data): string
    {
        $dictionary = [];
        for ($i = 0; $i < 256; $i++) {
            $dictionary[$i] = chr($i);
        }
        $next = 258;
        $codeLength = 9;
        $out = '';
        $previous = null;
        $buffer = 0;
        $bufferLength = 0;
        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $buffer = ($buffer << 8) | ord($data[$i]);
            $bufferLength += 8;
            while ($bufferLength >= $codeLength) {
                $code = ($buffer >> ($bufferLength - $codeLength)) & ((1 << $codeLength) - 1);
                $bufferLength -= $codeLength;
                if ($code === 256) {
                    $dictionary = array_slice($dictionary, 0, 256);
                    $next = 258;
                    $codeLength = 9;
                    $previous = null;

                    continue;
                }
                if ($code === 257) {
                    return $out;
                }
                if (isset($dictionary[$code])) {
                    $entry = $dictionary[$code];
                } elseif ($previous !== null) {
                    $entry = $previous.$previous[0];
                } else {
                    return $out;
                }
                $out .= $entry;
                if ($previous !== null) {
                    $dictionary[$next++] = $previous.$entry[0];
                    if ($next + 1 >= (1 << $codeLength) && $codeLength < 12) {
                        $codeLength++;
                    }
                }
                $previous = $entry;
            }
        }

        return $out;
    }
}
