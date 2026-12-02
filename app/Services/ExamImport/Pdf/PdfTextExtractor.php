<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF kontent oqimlarini bajarib, matnni joylashuvi bilan ajratadi va qatorlarga yig'adi.
 *
 * - Burilgan matn (diagonal suv belgilari, masalan "1000007299267 eMaktab") tashlab yuboriladi.
 * - Kursiv/qalin shriftlar <i>/<b>, ko'tarilgan/tushirilgan matn <sup>/<sub> sifatida saqlanadi.
 * - Qator ichidagi katta bo'shliqlar TAB (ustun/jadval) sifatida belgilanadi.
 * - Ikki ustunli sahifalar avval chap, keyin o'ng ustun tartibida o'qiladi.
 * - Rasmlar o'rni belgilanadi, JPEG va oddiy RGB/kulrang rasmlar ajratib olinadi.
 */
final class PdfTextExtractor
{
    private const MAX_OPERATIONS = 400000;

    private const MAX_IMAGE_PIXELS = 4000000;

    /** @var list<array<string, mixed>> joriy sahifa bo'laklari */
    private array $fragments = [];

    /** @var list<array<string, mixed>> joriy sahifa rasmlari */
    private array $pageImages = [];

    /** @var list<array{0: float, 1: float, 2: float}> vertikal chiziqlar [x, y0, y1] */
    private array $vertical = [];

    /** @var list<array{0: float, 1: float, 2: float}>|null bir chiziqda yotgan, tutash vertikal kesmalar birlashtirilgan */
    private ?array $mergedVertical = null;

    /** @var list<array{0: float, 1: float, 2: float}> gorizontal chiziqlar [y, x0, x1] */
    private array $horizontal = [];

    /** @var array<string, PdfFont> */
    private array $fontCache = [];

    private int $operations = 0;

    /** @var list<array{page: int, data: string, ext: string, width: int, height: int}> */
    private array $images = [];

    public function __construct(
        private readonly PdfDocument $document,
        private readonly int $maxPages = 80,
        private readonly bool $extractImages = true,
        private readonly int $maxImages = 40,
    ) {}

    /**
     * @return array{pages: list<array{number: int, lines: list<array<string, mixed>>}>, images: list<array<string, mixed>>, page_count: int}
     */
    public function extract(): array
    {
        $pages = $this->document->pages();
        $result = [];

        foreach (array_slice($pages, 0, $this->maxPages) as $index => $page) {
            $this->fragments = [];
            $this->pageImages = [];
            $this->vertical = [];
            $this->mergedVertical = null;
            $this->horizontal = [];
            $this->operations = 0;

            try {
                $content = $this->document->pageContent($page['dict']);
                $this->run($content, $page['resources'], [1, 0, 0, 1, 0, 0], 0);
            } catch (\Throwable) {
                // Bitta sahifa xatosi butun importni to'xtatmasin.
            }

            $result[] = [
                'number' => $index + 1,
                'lines' => $this->buildLines($page['box'], $index + 1),
            ];
        }

        return ['pages' => $result, 'images' => $this->images, 'page_count' => count($pages)];
    }

    /**
     * @param  array<string, mixed>  $resources
     * @param  array<int, float>  $ctm
     */
    private function run(string $content, array $resources, array $ctm, int $depth): void
    {
        if ($depth > 6 || $content === '') {
            return;
        }

        $lexer = new PdfLexer($content);
        $operands = [];
        $stack = [];
        $state = $this->initialState($ctm);
        $length = strlen($content);
        $path = [];
        $cursor = null;

        while ($lexer->pos < $length) {
            if (++$this->operations > self::MAX_OPERATIONS) {
                return;
            }

            $token = $lexer->readValue(false);
            if ($token === null && $lexer->pos >= $length) {
                break;
            }

            if (! $token instanceof PdfOperator) {
                $operands[] = $token;
                if (count($operands) > 64) {
                    array_shift($operands);
                }

                continue;
            }

            $op = $token->name;

            switch ($op) {
                case 'q':
                    $stack[] = $state;
                    break;
                case 'Q':
                    if ($stack !== []) {
                        $saved = array_pop($stack);
                        // Matn holati (Tm) grafik holatga kirmaydi, lekin shrift kiradi.
                        $saved['tm'] = $state['tm'];
                        $saved['tlm'] = $state['tlm'];
                        $state = $saved;
                    }
                    break;
                case 'cm':
                    if (count($operands) >= 6) {
                        $m = array_map('floatval', array_slice($operands, -6));
                        $state['ctm'] = self::mul($m, $state['ctm']);
                    }
                    break;
                case 'BT':
                    $state['tm'] = $state['tlm'] = [1, 0, 0, 1, 0, 0];
                    break;
                case 'Tf':
                    if (count($operands) >= 2) {
                        $state['font'] = $this->font($resources, (string) $operands[count($operands) - 2]);
                        $state['size'] = (float) $operands[count($operands) - 1];
                    }
                    break;
                case 'Tc':
                    $state['tc'] = (float) end($operands);
                    break;
                case 'Tw':
                    $state['tw'] = (float) end($operands);
                    break;
                case 'Tz':
                    $state['th'] = ((float) end($operands)) / 100;
                    break;
                case 'TL':
                    $state['tl'] = (float) end($operands);
                    break;
                case 'Ts':
                    $state['ts'] = (float) end($operands);
                    break;
                case 'Td':
                case 'TD':
                    if (count($operands) >= 2) {
                        $tx = (float) $operands[count($operands) - 2];
                        $ty = (float) $operands[count($operands) - 1];
                        if ($op === 'TD') {
                            $state['tl'] = -$ty;
                        }
                        $state['tlm'] = self::mul([1, 0, 0, 1, $tx, $ty], $state['tlm']);
                        $state['tm'] = $state['tlm'];
                    }
                    break;
                case 'Tm':
                    if (count($operands) >= 6) {
                        $state['tlm'] = array_map('floatval', array_slice($operands, -6));
                        $state['tm'] = $state['tlm'];
                    }
                    break;
                case 'T*':
                    $state['tlm'] = self::mul([1, 0, 0, 1, 0, -$state['tl']], $state['tlm']);
                    $state['tm'] = $state['tlm'];
                    break;
                case 'Tj':
                    $string = end($operands);
                    if ($string instanceof PdfString) {
                        $this->showText($state, [$string]);
                    }
                    break;
                case 'TJ':
                    $array = end($operands);
                    if (is_array($array)) {
                        $this->showText($state, $array);
                    }
                    break;
                case "'":
                case '"':
                    if ($op === '"' && count($operands) >= 3) {
                        $state['tw'] = (float) $operands[count($operands) - 3];
                        $state['tc'] = (float) $operands[count($operands) - 2];
                    }
                    $state['tlm'] = self::mul([1, 0, 0, 1, 0, -$state['tl']], $state['tlm']);
                    $state['tm'] = $state['tlm'];
                    $string = end($operands);
                    if ($string instanceof PdfString) {
                        $this->showText($state, [$string]);
                    }
                    break;
                case 'Do':
                    $name = end($operands);
                    if (is_string($name)) {
                        $this->doXObject($resources, $name, $state['ctm'], $depth);
                    }
                    break;
                case 're':
                    if (count($operands) >= 4) {
                        [$rx, $ry, $rw, $rh] = array_map('floatval', array_slice($operands, -4));
                        $path[] = ['rect', $this->point($rx, $ry, $state['ctm']), $this->point($rx + $rw, $ry + $rh, $state['ctm'])];
                    }
                    break;
                case 'm':
                    if (count($operands) >= 2) {
                        $cursor = $this->point((float) $operands[count($operands) - 2], (float) end($operands), $state['ctm']);
                    }
                    break;
                case 'l':
                    if (count($operands) >= 2 && $cursor !== null) {
                        $to = $this->point((float) $operands[count($operands) - 2], (float) end($operands), $state['ctm']);
                        $path[] = ['line', $cursor, $to];
                        $cursor = $to;
                    }
                    break;
                case 'S': case 's': case 'f': case 'F': case 'f*': case 'B': case 'B*': case 'b': case 'b*':
                    $this->commitPath($path, in_array($op, ['S', 's', 'B', 'B*', 'b', 'b*'], true));
                    $path = [];
                    break;
                case 'n':
                    $path = [];
                    break;
                case 'BI':
                    // Inline rasm: ID ... EI ni o'tkazib yuboramiz.
                    $end = strpos($content, 'ID', $lexer->pos);
                    if ($end !== false) {
                        $ei = preg_match('/\sEI(?=\s|$)/', $content, $m, PREG_OFFSET_CAPTURE, $end + 2);
                        $lexer->pos = $ei ? (int) $m[0][1] + 3 : $length;
                    }
                    break;
            }

            $operands = [];
        }
    }

    /**
     * @param  array<int, float>  $ctm
     * @return array{0: float, 1: float}
     */
    private function point(float $x, float $y, array $ctm): array
    {
        return [$x * $ctm[0] + $y * $ctm[2] + $ctm[4], $x * $ctm[1] + $y * $ctm[3] + $ctm[5]];
    }

    /**
     * Chizilgan yo'llardan jadval chegaralarini (vertikal/gorizontal chiziqlar) yig'adi.
     *
     * @param  list<array{0: string, 1: array{0: float, 1: float}, 2: array{0: float, 1: float}}>  $path
     */
    private function commitPath(array $path, bool $stroked): void
    {
        foreach ($path as [$kind, $a, $b]) {
            $x0 = min($a[0], $b[0]);
            $x1 = max($a[0], $b[0]);
            $y0 = min($a[1], $b[1]);
            $y1 = max($a[1], $b[1]);
            $w = $x1 - $x0;
            $h = $y1 - $y0;

            if ($kind === 'rect' && $w <= 3 && $h > 3) {
                $this->vertical[] = [($x0 + $x1) / 2, $y0, $y1];
            } elseif ($kind === 'rect' && $h <= 3 && $w > 3) {
                $this->horizontal[] = [($y0 + $y1) / 2, $x0, $x1];
            } elseif ($kind === 'rect' && $stroked && $w > 3 && $h > 3) {
                $this->vertical[] = [$x0, $y0, $y1];
                $this->vertical[] = [$x1, $y0, $y1];
                $this->horizontal[] = [$y0, $x0, $x1];
                $this->horizontal[] = [$y1, $x0, $x1];
            } elseif ($kind === 'line' && $stroked) {
                if ($w < 1.5 && $h > 3) {
                    $this->vertical[] = [($x0 + $x1) / 2, $y0, $y1];
                } elseif ($h < 1.5 && $w > 3) {
                    $this->horizontal[] = [($y0 + $y1) / 2, $x0, $x1];
                }
            }
        }

        if (count($this->vertical) > 5000) {
            $this->vertical = array_slice($this->vertical, -5000);
        }
        if (count($this->horizontal) > 5000) {
            $this->horizontal = array_slice($this->horizontal, -5000);
        }
    }

    /**
     * @param  array<int, float>  $ctm
     * @return array<string, mixed>
     */
    private function initialState(array $ctm): array
    {
        return [
            'ctm' => $ctm,
            'tm' => [1, 0, 0, 1, 0, 0],
            'tlm' => [1, 0, 0, 1, 0, 0],
            'font' => null,
            'size' => 12.0,
            'tc' => 0.0,
            'tw' => 0.0,
            'th' => 1.0,
            'tl' => 0.0,
            'ts' => 0.0,
        ];
    }

    /**
     * @param  array<string, mixed>  $state
     * @param  array<int, mixed>  $items
     */
    private function showText(array &$state, array $items): void
    {
        /** @var PdfFont|null $font */
        $font = $state['font'];
        $size = (float) $state['size'];
        $th = (float) $state['th'];

        $current = null;

        foreach ($items as $item) {
            if (is_int($item) || is_float($item)) {
                $tx = -((float) $item) / 1000 * $size * $th;
                $state['tm'] = self::mul([1, 0, 0, 1, $tx, 0], $state['tm']);
                $em = -((float) $item) / 1000;
                if ($current !== null) {
                    if ($em > 1.5) {
                        $this->pushFragment($current, $state, $font);
                        $current = null;
                    } elseif ($em > 0.18 && ! str_ends_with($current['text'], ' ')) {
                        $current['text'] .= ' ';
                    }
                }

                continue;
            }

            if (! $item instanceof PdfString || $font === null) {
                continue;
            }

            foreach ($font->decode($item->bytes) as $glyph) {
                if ($current === null) {
                    $trm = self::mul([$size * $th, 0, 0, $size, 0, (float) $state['ts']], self::mul($state['tm'], $state['ctm']));
                    $current = ['trm' => $trm, 'text' => ''];
                }

                $current['text'] .= $glyph['text'];
                $advance = ($glyph['width'] / 1000 * $size + (float) $state['tc'] + ($glyph['space'] ? (float) $state['tw'] : 0.0)) * $th;
                $state['tm'] = self::mul([1, 0, 0, 1, $advance, 0], $state['tm']);
            }
        }

        if ($current !== null) {
            $this->pushFragment($current, $state, $font);
        }
    }

    /**
     * @param  array<string, mixed>  $current
     * @param  array<string, mixed>  $state
     */
    private function pushFragment(array $current, array $state, ?PdfFont $font): void
    {
        $text = (string) preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/u', '', (string) $current['text']);
        if ($text === '' || trim($text) === '') {
            return;
        }

        $trm = $current['trm'];
        $endTrm = self::mul([(float) $state['size'] * (float) $state['th'], 0, 0, (float) $state['size'], 0, (float) $state['ts']], self::mul($state['tm'], $state['ctm']));

        $scaleX = hypot($trm[0], $trm[1]);
        $scaleY = hypot($trm[2], $trm[3]);
        $rotated = $scaleX <= 0.0001
            || abs($trm[1]) > 0.15 * $scaleX
            || abs($trm[2]) > 0.15 * $scaleY
            || $trm[0] < 0
            || $trm[3] < 0;

        $this->fragments[] = [
            'x0' => $trm[4],
            'x1' => max($trm[4], $endTrm[4]),
            'y' => $trm[5],
            'size' => max(1.0, $scaleY),
            'text' => $text,
            'italic' => $font?->italic ?? false,
            'bold' => $font?->bold ?? false,
            'rotated' => $rotated,
        ];
    }

    /**
     * @param  array<string, mixed>  $resources
     */
    private function font(array $resources, string $name): ?PdfFont
    {
        $fonts = $this->document->resolveDict($resources['Font'] ?? []);
        $ref = $fonts[$name] ?? null;
        if ($ref === null) {
            return null;
        }

        $key = $ref instanceof PdfRef ? 'r'.$ref->num : 'n'.$name.spl_object_id((object) $fonts);
        if (! isset($this->fontCache[$key])) {
            try {
                $this->fontCache[$key] = new PdfFont($this->document, $this->document->resolveDict($ref));
            } catch (\Throwable) {
                return null;
            }
        }

        return $this->fontCache[$key];
    }

    /**
     * @param  array<string, mixed>  $resources
     * @param  array<int, float>  $ctm
     */
    private function doXObject(array $resources, string $name, array $ctm, int $depth): void
    {
        $xobjects = $this->document->resolveDict($resources['XObject'] ?? []);
        $object = $this->document->resolve($xobjects[$name] ?? null);
        if (! $object instanceof PdfStream) {
            return;
        }

        $subtype = $object->dict['Subtype'] ?? null;

        if ($subtype === 'Form') {
            $matrix = $this->document->resolve($object->dict['Matrix'] ?? null);
            $matrix = is_array($matrix) && count($matrix) === 6 ? array_map('floatval', $matrix) : [1, 0, 0, 1, 0, 0];
            $formResources = isset($object->dict['Resources']) ? $this->document->resolveDict($object->dict['Resources']) : $resources;
            $this->run($this->document->decodeStream($object), $formResources, self::mul($matrix, $ctm), $depth + 1);

            return;
        }

        if ($subtype === 'Image') {
            $this->recordImage($object, $ctm);
        }
    }

    /**
     * @param  array<int, float>  $ctm
     */
    private function recordImage(PdfStream $image, array $ctm): void
    {
        $displayWidth = hypot($ctm[0], $ctm[1]);
        $displayHeight = hypot($ctm[2], $ctm[3]);
        if ($displayWidth < 8 || $displayHeight < 8) {
            return;
        }

        $marker = [
            'x0' => min($ctm[4], $ctm[4] + $ctm[0]),
            'x1' => max($ctm[4], $ctm[4] + $ctm[0]),
            'y' => max($ctm[5], $ctm[5] + $ctm[3]),
            'bottom' => min($ctm[5], $ctm[5] + $ctm[3]),
            'width' => $displayWidth,
            'height' => $displayHeight,
            'image_index' => null,
        ];

        if ($this->extractImages && count($this->images) < $this->maxImages) {
            $extracted = $this->imageBytes($image);
            if ($extracted !== null) {
                $this->images[] = $extracted;
                $marker['image_index'] = count($this->images) - 1;
            }
        }

        $this->pageImages[] = $marker;
    }

    /**
     * @return array{data: string, ext: string, width: int, height: int}|null
     */
    private function imageBytes(PdfStream $image): ?array
    {
        $dict = $image->dict;
        $filters = $this->document->resolve($dict['Filter'] ?? []);
        $filters = is_array($filters) ? $filters : [$filters];
        $last = (string) (end($filters) ?: '');
        $width = (int) $this->document->resolve($dict['Width'] ?? 0);
        $height = (int) $this->document->resolve($dict['Height'] ?? 0);

        if ($width < 4 || $height < 4 || $width * $height > self::MAX_IMAGE_PIXELS) {
            return null;
        }

        try {
            $data = $this->document->decodeStream($image);
        } catch (\Throwable) {
            return null;
        }

        if (in_array($last, ['DCTDecode', 'DCT'], true)) {
            return str_starts_with($data, "\xFF\xD8") ? ['data' => $data, 'ext' => 'jpg', 'width' => $width, 'height' => $height] : null;
        }

        if ($last !== '' && ! in_array($last, ['FlateDecode', 'Fl', 'LZWDecode', 'LZW', 'RunLengthDecode', 'ASCII85Decode', 'ASCIIHexDecode'], true)) {
            return null;
        }

        if (! function_exists('imagecreatetruecolor') || (int) $this->document->resolve($dict['BitsPerComponent'] ?? 8) !== 8) {
            return null;
        }

        $colorSpace = $this->document->resolve($dict['ColorSpace'] ?? 'DeviceRGB');
        if (is_array($colorSpace) && ($colorSpace[0] ?? null) === 'ICCBased') {
            $profile = $this->document->resolve($colorSpace[1] ?? null);
            $components = $profile instanceof PdfStream ? (int) $this->document->resolve($profile->dict['N'] ?? 3) : 3;
            $colorSpace = $components === 1 ? 'DeviceGray' : ($components === 4 ? 'DeviceCMYK' : 'DeviceRGB');
        }

        $components = match ($colorSpace) {
            'DeviceGray', 'CalGray' => 1,
            'DeviceRGB', 'CalRGB' => 3,
            default => 0,
        };
        if ($components === 0 || strlen($data) < $width * $height * $components) {
            return null;
        }

        $canvas = imagecreatetruecolor($width, $height);
        if ($canvas === false) {
            return null;
        }

        $offset = 0;
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if ($components === 1) {
                    $v = ord($data[$offset++]);
                    $r = $g = $b = $v;
                } else {
                    $r = ord($data[$offset++]);
                    $g = ord($data[$offset++]);
                    $b = ord($data[$offset++]);
                }
                imagesetpixel($canvas, $x, $y, ($r << 16) | ($g << 8) | $b);
            }
        }

        ob_start();
        imagepng($canvas);
        $png = (string) ob_get_clean();
        imagedestroy($canvas);

        return $png === '' ? null : ['data' => $png, 'ext' => 'png', 'width' => $width, 'height' => $height];
    }

    /**
     * Sahifa bo'laklarini o'qish tartibidagi qatorlarga yig'adi.
     *
     * @param  array{0: float, 1: float, 2: float, 3: float}  $box
     * @return list<array<string, mixed>>
     */
    private function buildLines(array $box, int $pageNumber): array
    {
        $fragments = array_values(array_filter($this->fragments, static fn (array $f): bool => ! $f['rotated']));
        if ($fragments === [] && $this->pageImages === []) {
            return [];
        }

        $columns = $this->splitColumns($fragments, $box);
        $lines = [];

        foreach ($columns as [$columnFragments, $x0, $x1]) {
            $images = array_values(array_filter(
                $this->pageImages,
                static fn (array $image): bool => ($image['x0'] + $image['x1']) / 2 >= $x0 && ($image['x0'] + $image['x1']) / 2 < $x1
            ));
            array_push($lines, ...$this->groupLines($columnFragments, $images, $pageNumber));
        }

        return $lines;
    }

    /**
     * Ikki ustunli sahifani aniqlash: o'rtadan o'tadigan bo'laklar deyarli yo'q, ikkala tomonda matn ko'p.
     *
     * @param  list<array<string, mixed>>  $fragments
     * @param  array{0: float, 1: float, 2: float, 3: float}  $box
     * @return list<array{0: list<array<string, mixed>>, 1: float, 2: float}>
     */
    private function splitColumns(array $fragments, array $box): array
    {
        $whole = [[$fragments, -INF, INF]];
        $count = count($fragments);
        if ($count < 30) {
            return $whole;
        }

        $width = $box[2] - $box[0];
        $best = null;
        for ($ratio = 0.38; $ratio <= 0.62; $ratio += 0.02) {
            $split = $box[0] + $width * $ratio;
            $crossing = 0;
            $left = 0;
            $right = 0;
            foreach ($fragments as $f) {
                if ($f['x0'] < $split - 2 && $f['x1'] > $split + 2) {
                    $crossing++;
                } elseif ($f['x1'] <= $split + 2) {
                    $left++;
                } else {
                    $right++;
                }
            }
            if ($best === null || $crossing < $best[1]) {
                $best = [$split, $crossing, $left, $right];
            }
        }

        [$split, $crossing, $left, $right] = $best;
        $leftLines = count(array_unique(array_map(static fn ($f) => (int) round($f['y']), array_filter($fragments, static fn ($f) => $f['x1'] <= $split + 2))));
        $rightLines = count(array_unique(array_map(static fn ($f) => (int) round($f['y']), array_filter($fragments, static fn ($f) => $f['x0'] >= $split - 2))));

        if ($crossing > max(2, 0.03 * $count) || $left < 0.25 * $count || $right < 0.25 * $count || $leftLines < 8 || $rightLines < 8) {
            return $whole;
        }

        $leftFragments = array_values(array_filter($fragments, static fn ($f) => ($f['x0'] + $f['x1']) / 2 < $split));
        $rightFragments = array_values(array_filter($fragments, static fn ($f) => ($f['x0'] + $f['x1']) / 2 >= $split));

        return [[$leftFragments, -INF, $split], [$rightFragments, $split, INF]];
    }

    /**
     * @param  list<array<string, mixed>>  $fragments
     * @param  list<array<string, mixed>>  $images
     * @return list<array<string, mixed>>
     */
    private function groupLines(array $fragments, array $images, int $pageNumber): array
    {
        usort($fragments, static fn ($a, $b) => [$b['y'], $a['x0']] <=> [$a['y'], $b['x0']]);

        $groups = [];
        foreach ($fragments as $fragment) {
            $lastIndex = count($groups) - 1;
            if ($lastIndex >= 0) {
                $group = &$groups[$lastIndex];
                $tolerance = 0.45 * max($fragment['size'], $group['size']);
                if (abs($group['y'] - $fragment['y']) <= $tolerance) {
                    $group['items'][] = $fragment;
                    if ($fragment['size'] > $group['size']) {
                        $group['size'] = $fragment['size'];
                        $group['y'] = $fragment['y'];
                    }
                    unset($group);

                    continue;
                }
                unset($group);
            }
            $groups[] = ['y' => $fragment['y'], 'size' => $fragment['size'], 'items' => [$fragment]];
        }

        $lines = [];
        $previousY = null;
        $previousSize = null;

        // Rasm belgilari qatorlar orasiga y bo'yicha qo'shiladi.
        $imageQueue = $images;
        usort($imageQueue, static fn ($a, $b) => $b['y'] <=> $a['y']);

        // Jadval ichidagi qatorlar: har biri uchun shu qatorni kesib o'tuvchi vertikal chegaralar.
        foreach ($groups as $index => $group) {
            $groups[$index]['borders'] = $this->bordersFor($group);
        }

        $count = count($groups);
        for ($index = 0; $index < $count; $index++) {
            $group = $groups[$index];

            while ($imageQueue !== [] && $imageQueue[0]['y'] > $group['y'] + $group['size'] * 0.5) {
                $lines[] = $this->imageLine(array_shift($imageQueue), $pageNumber);
            }

            $gapBefore = $previousY !== null && ($previousY - $group['y']) > 1.9 * max($group['size'], (float) $previousSize);

            if ($group['borders'] !== null) {
                $run = [$group];
                while ($index + 1 < $count && $groups[$index + 1]['borders'] !== null
                    && $this->sameTable($run[0]['borders'], $groups[$index + 1]['borders'])) {
                    $run[] = $groups[++$index];
                }

                $table = $this->composeTable($run);
                if ($table !== null) {
                    $table['page'] = $pageNumber;
                    $table['gap_before'] = $gapBefore;
                    $table['y'] = $group['y'];
                    $table['size'] = $group['size'];
                    $lines[] = $table;

                    $last = end($run);
                    $previousY = $last['y'];
                    $previousSize = $last['size'];

                    continue;
                }

                $index -= count($run) - 1;
            }

            $line = $this->composeLine($group);
            $line['page'] = $pageNumber;
            $line['gap_before'] = $gapBefore;
            $line['y'] = $group['y'];
            $line['size'] = $group['size'];
            $lines[] = $line;

            $previousY = $group['y'];
            $previousSize = $group['size'];
        }

        foreach ($imageQueue as $image) {
            $lines[] = $this->imageLine($image, $pageNumber);
        }

        return $lines;
    }

    /**
     * Qatorni kesib o'tuvchi vertikal jadval chegaralari (kamida 2 ta va matn ular orasida bo'lsa).
     *
     * @param  array<string, mixed>  $group
     * @return list<float>|null
     */
    private function bordersFor(array $group): ?array
    {
        if ($this->vertical === []) {
            return null;
        }

        if ($this->mergedVertical === null) {
            $this->mergedVertical = $this->mergeVertical($this->vertical);
        }

        $low = $group['y'] - 0.2 * $group['size'];
        $high = $group['y'] + 0.6 * $group['size'];
        $xs = [];
        foreach ($this->mergedVertical as [$x, $y0, $y1]) {
            if ($y0 <= $low && $y1 >= $high) {
                $xs[] = $x;
            }
        }
        if (count($xs) < 2) {
            return null;
        }

        sort($xs);
        $clustered = [];
        foreach ($xs as $x) {
            if ($clustered === [] || $x - end($clustered) > 2.0) {
                $clustered[] = $x;
            }
        }
        if (count($clustered) < 2) {
            return null;
        }

        $minX = min(array_column($group['items'], 'x0'));
        $maxX = max(array_column($group['items'], 'x1'));
        if ($minX < $clustered[0] - 2 || $maxX > end($clustered) + 2) {
            return null;
        }

        return $clustered;
    }

    /**
     * Jadval katakchalari chegaralari odatda har bir satr uchun alohida chiziladi;
     * bir x da yotgan va bir-biriga tutashgan kesmalarni bitta uzun chiziqqa birlashtiramiz.
     *
     * @param  list<array{0: float, 1: float, 2: float}>  $segments
     * @return list<array{0: float, 1: float, 2: float}>
     */
    private function mergeVertical(array $segments): array
    {
        usort($segments, static fn ($a, $b) => [round($a[0]), $a[1]] <=> [round($b[0]), $b[1]]);
        $merged = [];
        foreach ($segments as $segment) {
            $last = count($merged) - 1;
            if ($last >= 0 && abs($merged[$last][0] - $segment[0]) <= 1.0 && $segment[1] <= $merged[$last][2] + 2.0) {
                $merged[$last][2] = max($merged[$last][2], $segment[2]);

                continue;
            }
            $merged[] = $segment;
        }

        return $merged;
    }

    /**
     * @param  list<float>  $a
     * @param  list<float>  $b
     */
    private function sameTable(array $a, array $b): bool
    {
        return abs($a[0] - $b[0]) < 3 && abs(end($a) - end($b)) < 3;
    }

    /**
     * Jadval qatorlarini katakchalarga bo'lib, gorizontal chegaralar bo'yicha satrlarga va
     * birlashgan (rowspan) katakchalarga yig'adi.
     *
     * @param  list<array<string, mixed>>  $run
     * @return array<string, mixed>|null
     */
    private function composeTable(array $run): ?array
    {
        // Barcha qatorlar chegaralarining birlashmasi = ustun chegaralari.
        $all = [];
        foreach ($run as $group) {
            array_push($all, ...$group['borders']);
        }
        sort($all);
        $bounds = [];
        foreach ($all as $x) {
            if ($bounds === [] || $x - end($bounds) > 2.0) {
                $bounds[] = $x;
            }
        }
        $columnCount = count($bounds) - 1;
        if ($columnCount < 1 || $columnCount > 12) {
            return null;
        }

        // Har bir vizual qatorni ustunlarga ajratamiz.
        $visual = [];
        foreach ($run as $group) {
            $cells = array_fill(0, $columnCount, []);
            foreach ($group['items'] as $item) {
                $center = ($item['x0'] + min($item['x1'], $item['x0'] + 4)) / 2;
                $column = 0;
                for ($c = 0; $c < $columnCount; $c++) {
                    if ($center >= $bounds[$c] - 1) {
                        $column = $c;
                    }
                }
                $cells[$column][] = $item;
            }
            $visual[] = ['y' => $group['y'], 'size' => $group['size'], 'cells' => $cells];
        }

        // Qatorlar orasidagi chegara har bir ustun uchun alohida tekshiriladi.
        $rowCount = count($visual);
        $breaks = [];
        for ($i = 0; $i < $rowCount - 1; $i++) {
            $breaks[$i] = array_fill(0, $columnCount, false);
        }

        // Har bir gorizontal chiziq ikki vizual qator asosiy chiziqlari (baseline) orasiga joylanadi.
        // Birlashgan katakchadagi matn chegara ustida turishi mumkin, shuning uchun oraliq kengroq olinadi.
        foreach ($this->horizontal as [$y, $x0, $x1]) {
            for ($k = 0; $k < $rowCount - 1; $k++) {
                if (! ($visual[$k]['y'] > $y && $y > $visual[$k + 1]['y'])) {
                    continue;
                }
                for ($c = 0; $c < $columnCount; $c++) {
                    $center = ($bounds[$c] + $bounds[$c + 1]) / 2;
                    if ($x0 <= $center && $x1 >= $center) {
                        $breaks[$k][$c] = true;
                    }
                }
                break;
            }
        }

        $hasHorizontal = $rowCount < 2 || collect($breaks)->flatten()->contains(true);

        // Mantiqiy satrlar: biror ustunda chegara bo'lsa — yangi satr.
        $rows = [[0]];
        for ($i = 0; $i < $rowCount - 1; $i++) {
            $newRow = $hasHorizontal
                ? in_array(true, $breaks[$i], true)
                : $this->startsNewRow($visual[$i + 1]['cells']);
            if ($newRow) {
                $rows[] = [$i + 1];
            } else {
                $rows[count($rows) - 1][] = $i + 1;
            }
        }

        // Har bir mantiqiy satr va ustun uchun matn.
        $grid = [];
        foreach ($rows as $r => $members) {
            for ($c = 0; $c < $columnCount; $c++) {
                $items = [];
                foreach ($members as $member) {
                    if ($visual[$member]['cells'][$c] !== []) {
                        $items[] = $visual[$member]['cells'][$c];
                    }
                }
                $grid[$r][$c] = $this->composeCell($items);
            }
        }

        // Rowspan: ustunda keyingi satr bilan oradagi chegara yo'q bo'lsa birlashtiramiz.
        $spans = [];
        $logicalCount = count($rows);
        for ($c = 0; $c < $columnCount; $c++) {
            $r = 0;
            while ($r < $logicalCount) {
                $span = 1;
                while ($hasHorizontal && $r + $span < $logicalCount) {
                    $boundaryVisual = $rows[$r + $span][0] - 1;
                    if (($breaks[$boundaryVisual][$c] ?? true) === true) {
                        break;
                    }
                    $span++;
                }
                $spans[$r][$c] = $span;
                for ($k = 1; $k < $span; $k++) {
                    $spans[$r + $k][$c] = 0;
                    $grid[$r][$c]['plain'] = trim($grid[$r][$c]['plain'].' '.$grid[$r + $k][$c]['plain']);
                    $grid[$r][$c]['rich'] = trim($grid[$r][$c]['rich'].' '.$grid[$r + $k][$c]['rich']);
                }
                $r += $span;
            }
        }

        $html = '<table>';
        $plainRows = [];
        $tableRows = [];
        for ($r = 0; $r < $logicalCount; $r++) {
            $html .= '<tr>';
            $plainCells = [];
            $rowCells = [];
            for ($c = 0; $c < $columnCount; $c++) {
                $span = $spans[$r][$c] ?? 1;
                if ($span === 0) {
                    continue;
                }
                $html .= '<td'.($span > 1 ? ' rowspan="'.$span.'"' : '').'>'.$grid[$r][$c]['rich'].'</td>';
                $plainCells[] = $grid[$r][$c]['plain'];
                $rowCells[] = $grid[$r][$c];
            }
            $html .= '</tr>';
            $plainRows[] = implode("\t", $plainCells);
            $tableRows[] = $rowCells;
        }
        $html .= '</table>';

        if (trim(implode('', $plainRows)) === '') {
            return null;
        }

        return [
            'type' => 'table',
            'html' => $html,
            'plain' => implode("\n", $plainRows),
            'rich' => $html,
            'rows' => $tableRows,
            'cells' => null,
        ];
    }

    /**
     * Chiziqsiz jadvalda: birinchi ustunda raqam bilan boshlangan matn yangi satrni bildiradi.
     *
     * @param  array<int, list<array<string, mixed>>>  $cells
     */
    private function startsNewRow(array $cells): bool
    {
        $first = $cells[0] ?? [];
        if ($first === []) {
            return false;
        }
        usort($first, static fn ($a, $b) => $a['x0'] <=> $b['x0']);

        return (bool) preg_match('/^\s*(\d{1,2}|[a-zа-я])\s*[.)]?(\s|$)/u', (string) $first[0]['text']);
    }

    /**
     * @param  list<list<array<string, mixed>>>  $visualParts  har bir vizual qatordagi bo'laklar
     * @return array{plain: string, rich: string}
     */
    private function composeCell(array $visualParts): array
    {
        $plain = [];
        $rich = [];
        foreach ($visualParts as $items) {
            $line = $this->composeLine(['y' => $items[0]['y'], 'size' => max(array_column($items, 'size')), 'items' => $items]);
            $plain[] = str_replace("\t", ' ', $line['plain']);
            $rich[] = str_replace("\t", ' ', $line['rich']);
        }

        return ['plain' => trim(implode(' ', $plain)), 'rich' => trim(implode(' ', $rich))];
    }

    /**
     * @param  array<string, mixed>  $image
     * @return array<string, mixed>
     */
    private function imageLine(array $image, int $pageNumber): array
    {
        return [
            'type' => 'image',
            'image_index' => $image['image_index'],
            'plain' => '',
            'rich' => '',
            'cells' => null,
            'page' => $pageNumber,
            'gap_before' => false,
            'y' => $image['y'],
            'size' => $image['height'],
        ];
    }

    /**
     * @param  array<string, mixed>  $group
     * @return array<string, mixed>
     */
    private function composeLine(array $group): array
    {
        $items = $group['items'];
        usort($items, static fn ($a, $b) => $a['x0'] <=> $b['x0']);

        $baseline = $group['y'];
        $lineSize = $group['size'];

        $cells = [['plain' => '', 'rich' => '']];
        $previous = null;
        $style = ['i' => false, 'b' => false, 'v' => ''];
        $richParts = [];

        foreach ($items as $item) {
            $text = $item['text'];
            $vertical = '';
            if ($item['size'] < 0.92 * $lineSize) {
                if ($item['y'] > $baseline + 0.18 * $lineSize) {
                    $vertical = 'sup';
                } elseif ($item['y'] < $baseline - 0.12 * $lineSize) {
                    $vertical = 'sub';
                }
            }

            if ($previous !== null) {
                $gap = $item['x0'] - $previous['x1'];
                $em = max($lineSize, 1.0);
                if ($gap > 2.2 * $em) {
                    $richParts[] = $this->closeStyles($style);
                    $cells[count($cells) - 1]['rich'] .= implode('', $richParts);
                    $richParts = [];
                    $style = ['i' => false, 'b' => false, 'v' => ''];
                    $cells[] = ['plain' => '', 'rich' => ''];
                } elseif ($gap > 0.16 * $em
                    && ! str_ends_with($cells[count($cells) - 1]['plain'], ' ')
                    && ! str_starts_with($text, ' ')
                    && $vertical === '' && $previous['vertical'] === '') {
                    $cells[count($cells) - 1]['plain'] .= ' ';
                    $richParts[] = ' ';
                }
            }

            $index = count($cells) - 1;
            $cells[$index]['plain'] .= $text;

            $wanted = ['i' => (bool) $item['italic'], 'b' => (bool) $item['bold'] && mb_strlen(trim($text)) > 0, 'v' => $vertical];
            if ($wanted !== $style) {
                $richParts[] = $this->closeStyles($style);
                $richParts[] = $this->openStyles($wanted);
                $style = $wanted;
            }
            $richParts[] = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            $item['vertical'] = $vertical;
            $previous = $item;
        }

        $richParts[] = $this->closeStyles($style);
        $cells[count($cells) - 1]['rich'] .= implode('', $richParts);

        $cells = array_map(static function (array $cell): array {
            $cell['plain'] = trim((string) preg_replace('/\s+/u', ' ', $cell['plain']));
            $cell['rich'] = trim((string) preg_replace('/\s+/u', ' ', (string) preg_replace('#<(i|b|sup|sub)></\1>#', '', $cell['rich'])));

            return $cell;
        }, $cells);
        $cells = array_values(array_filter($cells, static fn (array $cell): bool => $cell['plain'] !== ''));

        return [
            'type' => 'text',
            'plain' => implode("\t", array_column($cells, 'plain')),
            'rich' => implode("\t", array_column($cells, 'rich')),
            'cells' => count($cells) > 1 ? $cells : null,
            'italic' => collect($items)->every(static fn ($i) => $i['italic']),
            'bold' => collect($items)->every(static fn ($i) => $i['bold']),
        ];
    }

    /**
     * @param  array{i: bool, b: bool, v: string}  $style
     */
    private function openStyles(array $style): string
    {
        return ($style['b'] ? '<b>' : '').($style['i'] ? '<i>' : '').($style['v'] !== '' ? '<'.$style['v'].'>' : '');
    }

    /**
     * @param  array{i: bool, b: bool, v: string}  $style
     */
    private function closeStyles(array $style): string
    {
        return ($style['v'] !== '' ? '</'.$style['v'].'>' : '').($style['i'] ? '</i>' : '').($style['b'] ? '</b>' : '');
    }

    /**
     * PDF matritsalarini ko'paytirish (qator-vektor konvensiyasi): A × B.
     *
     * @param  array<int, float>  $a
     * @param  array<int, float>  $b
     * @return array<int, float>
     */
    private static function mul(array $a, array $b): array
    {
        return [
            $a[0] * $b[0] + $a[1] * $b[2],
            $a[0] * $b[1] + $a[1] * $b[3],
            $a[2] * $b[0] + $a[3] * $b[2],
            $a[2] * $b[1] + $a[3] * $b[3],
            $a[4] * $b[0] + $a[5] * $b[2] + $b[4],
            $a[4] * $b[1] + $a[5] * $b[3] + $b[5],
        ];
    }
}
