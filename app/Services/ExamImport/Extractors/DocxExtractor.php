<?php

namespace App\Services\ExamImport\Extractors;

use App\Services\ExamImport\ExtractedDocument;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use ZipArchive;

/**
 * Word (.docx) -> ExtractedDocument.
 *
 * - Avtomatik raqamlash (1., A), a) ...) numbering.xml bo'yicha qayta tiklanadi.
 * - Qalin/kursiv/tagiga chizilgan, daraja/indeks (sup/sub) saqlanadi.
 * - Jadvallar HTML <table> ga (colspan/rowspan bilan) aylantiriladi.
 * - Formulalar (OMML) o'qiladigan matnga: kasr a/b, daraja <sup>, ildiz √(...) va h.k.
 * - Rasmlar (png/jpg/gif/webp) ajratib olinadi va o'rni belgilanadi.
 * - Rang/marker bilan ajratilgan matn "belgilangan" deb qayd qilinadi (to'g'ri javobni topish uchun).
 */
class DocxExtractor
{
    private const W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    private const M = 'http://schemas.openxmlformats.org/officeDocument/2006/math';

    private const R = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private const MAX_XML_BYTES = 40 * 1024 * 1024;

    private ?ZipArchive $zip = null;

    private DOMXPath $xpath;

    /** @var array<string, string> rId => zip ichidagi yo'l */
    private array $relationships = [];

    /** @var array<string, array<int, array{fmt: string, text: string, start: int}>> numId => ilvl => format */
    private array $numbering = [];

    /** @var array<string, array<int, int>> numId => ilvl => joriy hisob */
    private array $counters = [];

    /** @var array<string, array{numId: string, ilvl: int}> uslub => raqamlash */
    private array $styleNumbering = [];

    /** @var list<array{data: string, ext: string}> */
    private array $images = [];

    /** @var array<string, int> rId => images indeksi */
    private array $imageIndexByRel = [];

    /** @var list<string> */
    private array $warnings = [];

    public function extract(string $path, string $fileName = ''): ExtractedDocument
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return new ExtractedDocument('docx', [], [], 0, null, null, ['Word faylni ochib bo‘lmadi.'], $fileName);
        }
        $this->zip = $zip;

        try {
            $xml = $this->readEntry('word/document.xml');
            if ($xml === null) {
                return new ExtractedDocument('docx', [], [], 0, null, null, ['Word fayl tuzilmasi buzilgan (document.xml topilmadi).'], $fileName);
            }

            $this->loadRelationships();
            $this->loadNumbering();
            $this->loadStyles();

            $dom = $this->dom($xml);
            if ($dom === null) {
                return new ExtractedDocument('docx', [], [], 0, null, null, ['Word fayl tuzilmasi buzilgan.'], $fileName);
            }

            $this->xpath = new DOMXPath($dom);
            $this->xpath->registerNamespace('w', self::W);
            $this->xpath->registerNamespace('m', self::M);

            $body = $this->xpath->query('//w:body')->item(0);
            $blocks = [];
            if ($body instanceof DOMElement) {
                $this->walkContainer($body, $blocks);
            }

            return new ExtractedDocument('docx', $blocks, $this->images, 0, null, null, $this->warnings, $fileName);
        } finally {
            $zip->close();
            $this->zip = null;
        }
    }

    /**
     * @param  list<array<string, mixed>>  $blocks
     */
    private function walkContainer(DOMElement $container, array &$blocks): void
    {
        foreach ($container->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            if ($child->namespaceURI === self::W && $child->localName === 'p') {
                foreach ($this->paragraphBlocks($child) as $block) {
                    $blocks[] = $block;
                }
            } elseif ($child->namespaceURI === self::W && $child->localName === 'tbl') {
                $table = $this->tableBlock($child);
                if ($table !== null) {
                    $blocks[] = $table;
                }
            } elseif ($child->namespaceURI === self::W && in_array($child->localName, ['sdt', 'sdtContent', 'customXml', 'ins', 'smartTag'], true)) {
                $this->walkContainer($child, $blocks);
            }
        }
    }

    /**
     * Bitta paragraf bir nechta qator bo'lishi mumkin (w:br bilan ajratilgan).
     *
     * @return list<array<string, mixed>>
     */
    private function paragraphBlocks(DOMElement $paragraph): array
    {
        $segments = [['rich' => '', 'plain' => '', 'flags' => []]];
        $imageBlocks = [];

        $prefix = $this->numberingPrefix($paragraph);
        if ($prefix !== '') {
            $segments[0]['plain'] = $prefix.' ';
            $segments[0]['rich'] = htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8').' ';
        }

        $this->collectRuns($paragraph, $segments, $imageBlocks);

        $blocks = [];
        foreach ($segments as $segment) {
            $plain = trim((string) preg_replace('/[ \x{00A0}]+/u', ' ', $segment['plain']));
            if ($plain === '') {
                continue;
            }

            $flags = $segment['flags'];
            $count = max(1, count($flags));
            $all = static fn (string $key): bool => $flags !== [] && count(array_filter($flags, static fn ($f) => $f[$key])) === $count;

            $blocks[] = [
                'type' => 'text',
                'plain' => $plain,
                'rich' => trim((string) preg_replace('/[ \x{00A0}]+/u', ' ', $segment['rich'])),
                'cells' => null,
                'gap_before' => false,
                'bold' => $all('bold'),
                'marked' => $all('highlight') || $all('color') || $all('underline'),
            ];
        }

        foreach ($imageBlocks as $imageBlock) {
            $blocks[] = $imageBlock;
        }

        return $blocks;
    }

    /**
     * @param  list<array{rich: string, plain: string, flags: list<array<string, bool>>}>  $segments
     * @param  list<array<string, mixed>>  $imageBlocks
     */
    private function collectRuns(DOMNode $node, array &$segments, array &$imageBlocks): void
    {
        foreach ($node->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $ns = $child->namespaceURI;
            $name = $child->localName;

            if ($ns === self::W && $name === 'r') {
                $this->appendRun($child, $segments, $imageBlocks);
            } elseif ($ns === self::M && in_array($name, ['oMath', 'oMathPara'], true)) {
                $math = $this->omml($child);
                $last = count($segments) - 1;
                $segments[$last]['rich'] .= $math['rich'];
                $segments[$last]['plain'] .= $math['plain'];
            } elseif ($ns === self::W && in_array($name, ['hyperlink', 'ins', 'smartTag', 'fldSimple', 'sdt', 'sdtContent', 'customXml'], true)) {
                $this->collectRuns($child, $segments, $imageBlocks);
            }
        }
    }

    /**
     * @param  list<array{rich: string, plain: string, flags: list<array<string, bool>>}>  $segments
     * @param  list<array<string, mixed>>  $imageBlocks
     */
    private function appendRun(DOMElement $run, array &$segments, array &$imageBlocks): void
    {
        $props = $this->firstChild($run, 'rPr');
        $bold = $this->flagOn($props, 'b');
        $italic = $this->flagOn($props, 'i');
        $underline = false;
        $vertical = '';
        $highlight = false;
        $color = false;

        if ($props !== null) {
            $u = $this->firstChild($props, 'u');
            $underline = $u !== null && ! in_array($u->getAttributeNS(self::W, 'val'), ['none', '0', 'false'], true);
            $va = $this->firstChild($props, 'vertAlign');
            $value = $va?->getAttributeNS(self::W, 'val');
            $vertical = $value === 'superscript' ? 'sup' : ($value === 'subscript' ? 'sub' : '');
            $hl = $this->firstChild($props, 'highlight');
            $highlight = $hl !== null && ! in_array($hl->getAttributeNS(self::W, 'val'), ['none', ''], true);
            $shd = $this->firstChild($props, 'shd');
            if ($shd !== null) {
                $fill = strtolower($shd->getAttributeNS(self::W, 'fill'));
                $highlight = $highlight || ($fill !== '' && ! in_array($fill, ['auto', 'ffffff'], true));
            }
            $c = $this->firstChild($props, 'color');
            $colorValue = strtolower((string) $c?->getAttributeNS(self::W, 'val'));
            $color = $colorValue !== '' && ! in_array($colorValue, ['auto', '000000', '000'], true);
        }

        foreach ($run->childNodes as $child) {
            if (! $child instanceof DOMElement || $child->namespaceURI !== self::W) {
                if ($child instanceof DOMElement && $child->localName === 'AlternateContent') {
                    $this->collectDrawings($child, $imageBlocks);
                }

                continue;
            }

            $last = count($segments) - 1;
            switch ($child->localName) {
                case 't':
                case 'delText':
                    if ($child->localName === 'delText') {
                        break;
                    }
                    $text = $child->textContent;
                    if ($text === '') {
                        break;
                    }
                    $escaped = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
                    $open = ($bold ? '<b>' : '').($italic ? '<i>' : '').($underline ? '<u>' : '').($vertical !== '' ? '<'.$vertical.'>' : '');
                    $close = ($vertical !== '' ? '</'.$vertical.'>' : '').($underline ? '</u>' : '').($italic ? '</i>' : '').($bold ? '</b>' : '');
                    $segments[$last]['rich'] .= trim($text) === '' ? $escaped : $open.$escaped.$close;
                    $segments[$last]['plain'] .= $text;
                    if (trim($text) !== '') {
                        $segments[$last]['flags'][] = ['bold' => $bold, 'highlight' => $highlight, 'color' => $color, 'underline' => $underline];
                    }
                    break;
                case 'tab':
                    $segments[$last]['rich'] .= ' ';
                    $segments[$last]['plain'] .= ' ';
                    break;
                case 'br':
                case 'cr':
                    $type = $child->getAttributeNS(self::W, 'type');
                    if ($type === 'page' || $type === '') {
                        $segments[] = ['rich' => '', 'plain' => '', 'flags' => []];
                    }
                    break;
                case 'drawing':
                case 'pict':
                case 'object':
                    $this->collectDrawings($child, $imageBlocks);
                    break;
                case 'sym':
                    $char = $child->getAttributeNS(self::W, 'char');
                    if ($char !== '' && ctype_xdigit($char)) {
                        $code = hexdec($char);
                        // Symbol shriftidagi F0xx kodlar — asosiy belgilar uchun yaqinlashtirish.
                        $symbol = $code >= 0xF000 ? self::symbolChar($code - 0xF000) : mb_chr($code, 'UTF-8');
                        $segments[$last]['rich'] .= htmlspecialchars((string) $symbol, ENT_QUOTES, 'UTF-8');
                        $segments[$last]['plain'] .= (string) $symbol;
                    }
                    break;
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $imageBlocks
     */
    private function collectDrawings(DOMElement $node, array &$imageBlocks): void
    {
        $ids = [];
        foreach ($node->getElementsByTagName('*') as $element) {
            if (! $element instanceof DOMElement) {
                continue;
            }
            if ($element->localName === 'blip') {
                $ids[] = $element->getAttributeNS(self::R, 'embed') ?: $element->getAttributeNS(self::R, 'link');
            } elseif ($element->localName === 'imagedata') {
                $ids[] = $element->getAttributeNS(self::R, 'id');
            }
        }

        foreach (array_unique(array_filter($ids)) as $rid) {
            $imageBlocks[] = ['type' => 'image', 'image_index' => $this->imageForRel($rid), 'plain' => '', 'rich' => '', 'gap_before' => false];
        }
    }

    private function imageForRel(string $rid): ?int
    {
        if (array_key_exists($rid, $this->imageIndexByRel)) {
            return $this->imageIndexByRel[$rid];
        }

        $this->imageIndexByRel[$rid] = null;
        $target = $this->relationships[$rid] ?? null;
        if ($target === null || count($this->images) >= (int) config('exam_import.max_images', 40)) {
            return null;
        }

        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        if (! in_array($ext, ['png', 'jpg', 'gif', 'webp'], true)) {
            $this->warnings[] = 'Ba’zi rasmlar ('.strtoupper($ext).' formati) ko‘chirilmadi — ularni qo‘lda qo‘shing.';
            $this->warnings = array_values(array_unique($this->warnings));

            return null;
        }

        $data = $this->readEntry($target, 8 * 1024 * 1024);
        if ($data === null || $data === '') {
            return null;
        }

        $this->images[] = ['data' => $data, 'ext' => $ext];

        return $this->imageIndexByRel[$rid] = count($this->images) - 1;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function tableBlock(DOMElement $table): ?array
    {
        $rows = [];
        foreach ($table->childNodes as $tr) {
            if (! $tr instanceof DOMElement || $tr->localName !== 'tr') {
                continue;
            }
            $cells = [];
            foreach ($tr->childNodes as $tc) {
                if (! $tc instanceof DOMElement || $tc->localName !== 'tc') {
                    continue;
                }
                $props = $this->firstChild($tc, 'tcPr');
                $span = 1;
                $merge = null;
                if ($props !== null) {
                    $gridSpan = $this->firstChild($props, 'gridSpan');
                    $span = max(1, (int) ($gridSpan?->getAttributeNS(self::W, 'val') ?: 1));
                    $vMerge = $this->firstChild($props, 'vMerge');
                    if ($vMerge !== null) {
                        $merge = $vMerge->getAttributeNS(self::W, 'val') === 'restart' ? 'restart' : 'continue';
                    }
                }

                $inner = [];
                $this->walkContainer($tc, $inner);
                $richParts = [];
                $plainParts = [];
                foreach ($inner as $block) {
                    if ($block['type'] === 'table') {
                        $richParts[] = $block['html'];
                        $plainParts[] = $block['plain'];
                    } elseif ($block['type'] === 'image') {
                        $richParts[] = '';
                    } else {
                        $richParts[] = $block['rich'];
                        $plainParts[] = $block['plain'];
                    }
                }

                $cells[] = [
                    'rich' => implode('<br>', array_filter($richParts, static fn ($p) => $p !== '')),
                    'plain' => implode(' ', array_filter($plainParts, static fn ($p) => $p !== '')),
                    'colspan' => $span,
                    'merge' => $merge,
                ];
            }
            if ($cells !== []) {
                $rows[] = $cells;
            }
        }

        if ($rows === []) {
            return null;
        }

        // vMerge -> rowspan: ustun pozitsiyasi gridSpan hisobga olingan holda.
        $positions = [];
        foreach ($rows as $r => $cells) {
            $col = 0;
            foreach ($cells as $c => $cell) {
                $positions[$r][$c] = $col;
                $col += $cell['colspan'];
            }
        }
        $rowspan = [];
        foreach ($rows as $r => $cells) {
            foreach ($cells as $c => $cell) {
                if ($cell['merge'] === 'continue') {
                    $rowspan[$r][$c] = 0;
                    // Yuqoridagi "restart" katakchani topib, rowspan ni oshiramiz.
                    for ($up = $r - 1; $up >= 0; $up--) {
                        $found = array_search($positions[$r][$c], $positions[$up] ?? [], true);
                        if ($found === false) {
                            break;
                        }
                        if (($rowspan[$up][$found] ?? 1) > 0) {
                            $rowspan[$up][$found] = ($rowspan[$up][$found] ?? 1) + 1;
                            break;
                        }
                    }
                } else {
                    $rowspan[$r][$c] = $rowspan[$r][$c] ?? 1;
                }
            }
        }

        $html = '<table>';
        $plainRows = [];
        $outRows = [];
        foreach ($rows as $r => $cells) {
            $html .= '<tr>';
            $plainCells = [];
            $outCells = [];
            foreach ($cells as $c => $cell) {
                $span = $rowspan[$r][$c] ?? 1;
                if ($span === 0) {
                    continue;
                }
                $html .= '<td'.($cell['colspan'] > 1 ? ' colspan="'.$cell['colspan'].'"' : '').($span > 1 ? ' rowspan="'.$span.'"' : '').'>'.$cell['rich'].'</td>';
                $plainCells[] = $cell['plain'];
                $outCells[] = ['plain' => $cell['plain'], 'rich' => $cell['rich']];
            }
            $html .= '</tr>';
            $plainRows[] = implode("\t", $plainCells);
            $outRows[] = $outCells;
        }
        $html .= '</table>';

        return [
            'type' => 'table',
            'html' => $html,
            'rich' => $html,
            'plain' => implode("\n", $plainRows),
            'rows' => $outRows,
            'cells' => null,
            'gap_before' => false,
        ];
    }

    /**
     * OMML formulani o'qiladigan matnga aylantiradi.
     *
     * @return array{rich: string, plain: string}
     */
    private function omml(DOMElement $node): array
    {
        $rich = $this->ommlNode($node);
        $plain = html_entity_decode(strip_tags($rich), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return ['rich' => $rich, 'plain' => $plain];
    }

    private function ommlNode(DOMNode $node): string
    {
        if ($node instanceof \DOMText) {
            return '';
        }
        if (! $node instanceof DOMElement) {
            return '';
        }

        $name = $node->namespaceURI === self::M ? $node->localName : null;
        $child = fn (string $local): string => ($el = $this->firstChildNs($node, self::M, $local)) ? $this->ommlChildren($el) : '';
        $wrap = static fn (string $s): string => mb_strlen(strip_tags($s)) > 1 ? '('.$s.')' : $s;

        return match ($name) {
            't' => htmlspecialchars($node->textContent, ENT_QUOTES, 'UTF-8'),
            'f' => $wrap($child('num')).'/'.$wrap($child('den')),
            'sSup' => $child('e').'<sup>'.$child('sup').'</sup>',
            'sSub' => $child('e').'<sub>'.$child('sub').'</sub>',
            'sSubSup' => $child('e').'<sub>'.$child('sub').'</sub><sup>'.$child('sup').'</sup>',
            'sPre' => '<sub>'.$child('sub').'</sub><sup>'.$child('sup').'</sup>'.$child('e'),
            'rad' => ($child('deg') !== '' ? '<sup>'.$child('deg').'</sup>' : '').'√'.$wrap($child('e')),
            'd' => $this->ommlDelimiter($node),
            'nary' => $this->ommlNary($node),
            'func' => $child('fName').' '.$child('e'),
            'limLow' => $child('e').'<sub>'.$child('lim').'</sub>',
            'limUpp' => $child('e').'<sup>'.$child('lim').'</sup>',
            'm' => implode('; ', array_map(fn ($row) => $this->ommlChildren($row), iterator_to_array($node->getElementsByTagNameNS(self::M, 'mr')))),
            'rPr', 'ctrlPr', 'fPr', 'sSupPr', 'sSubPr', 'radPr', 'dPr', 'naryPr', 'funcPr', 'oMathParaPr', 'mPr', 'accPr', 'barPr', 'eqArrPr', 'boxPr', 'borderBoxPr', 'groupChrPr', 'limLowPr', 'limUppPr', 'sPrePr', 'sSubSupPr' => '',
            default => $this->ommlChildren($node),
        };
    }

    private function ommlChildren(DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $child) {
            $out .= $this->ommlNode($child);
        }

        return $out;
    }

    private function ommlDelimiter(DOMElement $node): string
    {
        $props = $this->firstChildNs($node, self::M, 'dPr');
        $beg = '(';
        $end = ')';
        $sep = '|';
        if ($props !== null) {
            foreach (['begChr' => 'beg', 'endChr' => 'end', 'sepChr' => 'sep'] as $tag => $var) {
                $el = $this->firstChildNs($props, self::M, $tag);
                if ($el !== null) {
                    $$var = $el->getAttributeNS(self::M, 'val');
                }
            }
        }

        $parts = [];
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement && $child->namespaceURI === self::M && $child->localName === 'e') {
                $parts[] = $this->ommlChildren($child);
            }
        }

        return htmlspecialchars($beg, ENT_QUOTES, 'UTF-8').implode(htmlspecialchars($sep, ENT_QUOTES, 'UTF-8'), $parts).htmlspecialchars($end, ENT_QUOTES, 'UTF-8');
    }

    private function ommlNary(DOMElement $node): string
    {
        $props = $this->firstChildNs($node, self::M, 'naryPr');
        $chr = '∫';
        if ($props !== null && ($el = $this->firstChildNs($props, self::M, 'chr')) !== null) {
            $chr = $el->getAttributeNS(self::M, 'val') ?: $chr;
        }
        $sub = ($el = $this->firstChildNs($node, self::M, 'sub')) ? $this->ommlChildren($el) : '';
        $sup = ($el = $this->firstChildNs($node, self::M, 'sup')) ? $this->ommlChildren($el) : '';
        $e = ($el = $this->firstChildNs($node, self::M, 'e')) ? $this->ommlChildren($el) : '';

        return htmlspecialchars($chr, ENT_QUOTES, 'UTF-8').($sub !== '' ? '<sub>'.$sub.'</sub>' : '').($sup !== '' ? '<sup>'.$sup.'</sup>' : '').' '.$e;
    }

    private function numberingPrefix(DOMElement $paragraph): string
    {
        $pPr = $this->firstChild($paragraph, 'pPr');
        if ($pPr === null) {
            return '';
        }

        $numId = null;
        $ilvl = 0;
        $numPr = $this->firstChild($pPr, 'numPr');
        if ($numPr !== null) {
            $numId = $this->firstChild($numPr, 'numId')?->getAttributeNS(self::W, 'val');
            $ilvl = (int) ($this->firstChild($numPr, 'ilvl')?->getAttributeNS(self::W, 'val') ?? 0);
        } else {
            $style = $this->firstChild($pPr, 'pStyle')?->getAttributeNS(self::W, 'val');
            if ($style !== null && isset($this->styleNumbering[$style])) {
                $numId = $this->styleNumbering[$style]['numId'];
                $ilvl = $this->styleNumbering[$style]['ilvl'];
            }
        }

        if ($numId === null || $numId === '0' || ! isset($this->numbering[$numId][$ilvl])) {
            return '';
        }

        $level = $this->numbering[$numId][$ilvl];
        if ($level['fmt'] === 'bullet' || $level['fmt'] === 'none') {
            return '';
        }

        // Hisoblagich: shu darajani oshiramiz, chuqurroq darajalarni nolga tushiramiz.
        $this->counters[$numId] ??= [];
        $this->counters[$numId][$ilvl] = isset($this->counters[$numId][$ilvl])
            ? $this->counters[$numId][$ilvl] + 1
            : $level['start'];
        foreach (array_keys($this->counters[$numId]) as $deeper) {
            if ($deeper > $ilvl) {
                unset($this->counters[$numId][$deeper]);
            }
        }

        return (string) preg_replace_callback('/%(\d)/', function ($m) use ($numId) {
            $lvl = (int) $m[1] - 1;
            $value = $this->counters[$numId][$lvl] ?? ($this->numbering[$numId][$lvl]['start'] ?? 1);
            $fmt = $this->numbering[$numId][$lvl]['fmt'] ?? 'decimal';

            return $this->formatNumber($value, $fmt);
        }, $level['text']);
    }

    private function formatNumber(int $value, string $format): string
    {
        return match ($format) {
            'upperLetter' => self::letters($value, false),
            'lowerLetter' => self::letters($value, true),
            'upperRoman' => self::roman($value),
            'lowerRoman' => strtolower(self::roman($value)),
            'russianUpper' => mb_substr('АБВГДЕЖЗИКЛМНОПРСТУФХЦЧШЩЭЮЯ', max(0, $value - 1) % 28, 1),
            'russianLower' => mb_substr('абвгдежзиклмнопрстуфхцчшщэюя', max(0, $value - 1) % 28, 1),
            default => (string) $value,
        };
    }

    private static function letters(int $value, bool $lower): string
    {
        $value = max(1, $value);
        $letter = chr(ord('A') + (($value - 1) % 26));
        $letter = str_repeat($letter, intdiv($value - 1, 26) + 1);

        return $lower ? strtolower($letter) : $letter;
    }

    private static function roman(int $value): string
    {
        $map = ['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
        $out = '';
        foreach ($map as $roman => $number) {
            while ($value >= $number) {
                $out .= $roman;
                $value -= $number;
            }
        }

        return $out;
    }

    private static function symbolChar(int $code): string
    {
        $map = [
            0x2D => '−', 0xB1 => '±', 0xB4 => '×', 0xB8 => '÷', 0xA3 => '≤', 0xB3 => '≥', 0xB9 => '≠', 0xBB => '≈',
            0xD6 => '√', 0xA5 => '∞', 0x70 => 'π', 0x61 => 'α', 0x62 => 'β', 0x67 => 'γ', 0x64 => 'δ', 0x44 => 'Δ',
            0x6C => 'λ', 0x6D => 'μ', 0x71 => 'θ', 0x6A => 'φ', 0x73 => 'σ', 0x53 => 'Σ', 0x57 => 'Ω', 0x77 => 'ω',
            0xB0 => '°', 0xAE => '→', 0xAC => '←', 0xDE => '⇒', 0xDB => '⇔', 0xCE => '∈', 0xC7 => '∩', 0xC8 => '∪',
        ];

        return $map[$code] ?? ($code >= 0x20 && $code < 0x7F ? chr($code) : '');
    }

    private function loadRelationships(): void
    {
        $xml = $this->readEntry('word/_rels/document.xml.rels');
        $dom = $xml ? $this->dom($xml) : null;
        if ($dom === null) {
            return;
        }

        foreach ($dom->getElementsByTagName('Relationship') as $rel) {
            if ($rel->getAttribute('TargetMode') === 'External') {
                continue;
            }
            $target = ltrim($rel->getAttribute('Target'), '/');
            $target = str_starts_with($target, 'word/') ? $target : 'word/'.$target;
            $this->relationships[$rel->getAttribute('Id')] = $this->normalizeZipPath($target);
        }
    }

    private function loadNumbering(): void
    {
        $xml = $this->readEntry('word/numbering.xml');
        $dom = $xml ? $this->dom($xml) : null;
        if ($dom === null) {
            return;
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', self::W);

        $abstract = [];
        foreach ($xpath->query('//w:abstractNum') as $node) {
            /** @var DOMElement $node */
            $id = $node->getAttributeNS(self::W, 'abstractNumId');
            foreach ($xpath->query('w:lvl', $node) as $lvl) {
                /** @var DOMElement $lvl */
                $ilvl = (int) $lvl->getAttributeNS(self::W, 'ilvl');
                $abstract[$id][$ilvl] = [
                    'fmt' => (string) ($xpath->query('w:numFmt', $lvl)->item(0)?->getAttributeNS(self::W, 'val') ?: 'decimal'),
                    'text' => (string) ($xpath->query('w:lvlText', $lvl)->item(0)?->getAttributeNS(self::W, 'val') ?? ''),
                    'start' => (int) ($xpath->query('w:start', $lvl)->item(0)?->getAttributeNS(self::W, 'val') ?: 1),
                ];
            }
        }

        foreach ($xpath->query('//w:num') as $node) {
            /** @var DOMElement $node */
            $numId = $node->getAttributeNS(self::W, 'numId');
            $abstractId = $xpath->query('w:abstractNumId', $node)->item(0)?->getAttributeNS(self::W, 'val');
            $levels = $abstract[$abstractId] ?? [];
            foreach ($xpath->query('w:lvlOverride', $node) as $override) {
                /** @var DOMElement $override */
                $ilvl = (int) $override->getAttributeNS(self::W, 'ilvl');
                $start = $xpath->query('w:startOverride', $override)->item(0)?->getAttributeNS(self::W, 'val');
                if ($start !== null && isset($levels[$ilvl])) {
                    $levels[$ilvl]['start'] = (int) $start;
                }
            }
            $this->numbering[$numId] = $levels;
        }
    }

    private function loadStyles(): void
    {
        $xml = $this->readEntry('word/styles.xml');
        $dom = $xml ? $this->dom($xml) : null;
        if ($dom === null) {
            return;
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', self::W);
        foreach ($xpath->query('//w:style[w:pPr/w:numPr/w:numId]') as $style) {
            /** @var DOMElement $style */
            $id = $style->getAttributeNS(self::W, 'styleId');
            $numId = $xpath->query('w:pPr/w:numPr/w:numId', $style)->item(0)?->getAttributeNS(self::W, 'val');
            $ilvl = (int) ($xpath->query('w:pPr/w:numPr/w:ilvl', $style)->item(0)?->getAttributeNS(self::W, 'val') ?? 0);
            if ($numId !== null) {
                $this->styleNumbering[$id] = ['numId' => $numId, 'ilvl' => $ilvl];
            }
        }
    }

    private function readEntry(string $name, int $limit = self::MAX_XML_BYTES): ?string
    {
        if ($this->zip === null) {
            return null;
        }

        $stat = $this->zip->statName($name);
        if ($stat === false || ($stat['size'] ?? 0) > $limit) {
            return null;
        }

        $data = $this->zip->getFromName($name);

        return $data === false ? null : $data;
    }

    private function dom(string $xml): ?DOMDocument
    {
        // XXE himoyasi: tashqi entity va DTD yuklanmaydi.
        if (preg_match('/<!DOCTYPE/i', substr($xml, 0, 2048))) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT | LIBXML_PARSEHUGE);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $loaded ? $dom : null;
    }

    private function normalizeZipPath(string $path): string
    {
        $parts = [];
        foreach (explode('/', str_replace('\\', '/', $path)) as $part) {
            if ($part === '..') {
                array_pop($parts);
            } elseif ($part !== '.' && $part !== '') {
                $parts[] = $part;
            }
        }

        return implode('/', $parts);
    }

    private function firstChild(?DOMNode $node, string $local): ?DOMElement
    {
        return $node === null ? null : $this->firstChildNs($node, self::W, $local);
    }

    private function firstChildNs(DOMNode $node, string $ns, string $local): ?DOMElement
    {
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement && $child->namespaceURI === $ns && $child->localName === $local) {
                return $child;
            }
        }

        return null;
    }

    private function flagOn(?DOMElement $props, string $local): bool
    {
        $el = $this->firstChild($props, $local);
        if ($el === null) {
            return false;
        }
        $value = $el->getAttributeNS(self::W, 'val');

        return ! in_array($value, ['0', 'false', 'off'], true);
    }
}
