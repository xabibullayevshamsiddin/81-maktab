<?php

namespace App\Services\ExamImport;

/**
 * AI'siz (qoidaga asoslangan) savol ajratuvchi.
 *
 * Taniydi:
 *  - savollar: "1.", "1)", "1-savol", "Savol 1";
 *  - javoblar: "A)", "A.", "(A)", kirill "А) Б) В) Г)", bir qatordagi "A) .. B) .. C) .. D) ..";
 *  - variantlar: "1-variant", "Variant 2", "Вариант 3" (yoki raqamlash 1 dan qayta boshlanishi);
 *  - ball belgisi: "(B – 2)", "(Q – 2,4)", "(3 ball)";
 *  - javoblar kaliti: "Javoblar", "Kalitlar", "Ответы", "Answer key" bo'limi yoki "1-A 2-C 3-B" qatori,
 *    son/harf jadvallari; variantga bo'lingan kalitlar;
 *  - belgilangan to'g'ri javob: "*B)", "+B)", "B) ... *" yoki faqat bitta javob qalin/rangli/marker bilan ajratilgan.
 */
class TextQuestionParser
{
    private const OPTION_LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

    private const CYRILLIC_OPTIONS = ['А' => 'A', 'Б' => 'B', 'В' => 'C', 'Г' => 'D', 'Д' => 'E', 'Е' => 'F'];

    /** @var list<array<string, mixed>> */
    private array $variants = [];

    private ?int $currentVariantIndex = null;

    /** @var array<string, mixed>|null */
    private ?array $question = null;

    /** @var array<string, array<int, string>> variant raqami ('' = umumiy) => [savol raqami => harf] */
    private array $answerKeys = [];

    private bool $inKeySection = false;

    private ?int $keyVariant = null;

    /** @var list<string> */
    private array $titleLines = [];

    /** @var list<string> */
    private array $warnings = [];

    private int $autoVariantCounter = 0;

    /** @var list<int> rasm indekslari — savolga hali biriktirilmagan */
    private array $pendingImages = [];

    /**
     * @return array{title: string|null, variants: list<array<string, mixed>>, answer_keys: array<string, array<int, string>>, warnings: list<string>}
     */
    public function parse(ExtractedDocument $document): array
    {
        $this->reset();

        foreach ($document->blocks as $block) {
            $this->consumeBlock($block);
        }
        $this->closeQuestion();

        $variants = array_values(array_filter(
            $this->variants,
            static fn (array $variant): bool => $variant['questions'] !== []
        ));

        $this->applyAnswerKeys($variants);

        return [
            'title' => $this->titleLines === [] ? null : implode(' · ', array_slice($this->titleLines, 0, 3)),
            'variants' => $variants,
            'answer_keys' => $this->answerKeys,
            'warnings' => array_values(array_unique($this->warnings)),
        ];
    }

    private function reset(): void
    {
        $this->variants = [];
        $this->currentVariantIndex = null;
        $this->question = null;
        $this->answerKeys = [];
        $this->inKeySection = false;
        $this->keyVariant = null;
        $this->titleLines = [];
        $this->warnings = [];
        $this->autoVariantCounter = 0;
        $this->pendingImages = [];
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function consumeBlock(array $block): void
    {
        $type = $block['type'] ?? 'text';

        if ($type === 'image') {
            if ($block['image_index'] !== null) {
                if ($this->question !== null) {
                    $this->question['images'][] = (int) $block['image_index'];
                } else {
                    $this->pendingImages[] = (int) $block['image_index'];
                }
            }

            return;
        }

        if ($type === 'table') {
            $this->consumeTable($block);

            return;
        }

        $plain = trim((string) ($block['plain'] ?? ''));
        if ($plain === '') {
            return;
        }

        // TAB bilan ajratilgan ustunlar (chiziqsiz jadval): har bir katakcha alohida qator sifatida.
        if (! empty($block['cells']) && ! $this->looksLikeOptionsRow($block['cells'])) {
            foreach ($block['cells'] as $index => $cell) {
                $this->consumeLine((string) $cell['plain'], (string) $cell['rich'], $block + ['gap_before' => $index === 0 && ($block['gap_before'] ?? false)]);
            }

            return;
        }

        $rich = (string) ($block['rich'] ?? htmlspecialchars($plain, ENT_QUOTES, 'UTF-8'));
        $this->consumeLine(str_replace("\t", ' ', $plain), str_replace("\t", ' ', $rich), $block);
    }

    /**
     * @param  list<array{plain: string, rich: string}>  $cells
     */
    private function looksLikeOptionsRow(array $cells): bool
    {
        return preg_match('/^\s*[(]?[A-FА-Е]\s*[).]/u', (string) ($cells[0]['plain'] ?? '')) === 1;
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function consumeLine(string $plain, string $rich, array $block): void
    {
        $plain = trim($plain);
        if ($plain === '') {
            return;
        }

        // 1) Variant sarlavhasi.
        $variantNumber = $this->matchVariantHeader($plain);
        if ($variantNumber !== null) {
            if ($this->inKeySection) {
                $this->keyVariant = $variantNumber;
                $this->collectKeyPairs($plain, true);

                return;
            }
            $this->closeQuestion();
            $this->startVariant($variantNumber);

            return;
        }

        // 2) Javoblar kaliti bo'limi.
        if ($this->matchKeyHeader($plain)) {
            $this->closeQuestion();
            $this->inKeySection = true;
            $this->keyVariant = $this->currentVariantNumber();
            $this->collectKeyPairs($plain, true);

            return;
        }

        if ($this->inKeySection) {
            if ($this->collectKeyPairs($plain, false) > 0) {
                return;
            }
            // Kalitdan keyin yana savollar boshlanishi mumkin.
            if (! preg_match('/^\s*\d{1,3}\s*[.)]\s+\pL/u', $plain)) {
                return;
            }
            $this->inKeySection = false;
        }

        // 3) Alohida "1-A 2-B 3-C ..." qatori (sarlavhasiz kalit).
        if ($this->isStandaloneKeyLine($plain)) {
            $this->closeQuestion();
            $this->keyVariant = $this->currentVariantNumber();
            $this->collectKeyPairs($plain, false);

            return;
        }

        // 4) Yangi savol.
        $start = $this->matchQuestionStart($plain);
        if ($start !== null && $this->acceptsNewQuestion($start['number'], $plain)) {
            $this->closeQuestion();
            $this->openQuestion($start['number']);
            $restPlain = $start['rest'];
            $restRich = self::stripVisiblePrefix($rich, mb_strlen($plain) - mb_strlen($restPlain));
            $this->consumeQuestionText($restPlain, $restRich, $block, true);

            return;
        }

        if ($this->question === null) {
            if ($this->variants === [] || $this->currentVariantQuestions() === 0) {
                if (mb_strlen($plain) <= 120 && count($this->titleLines) < 5) {
                    $this->titleLines[] = $plain;
                }
            }

            return;
        }

        $this->consumeQuestionText($plain, $rich, $block, false);
    }

    /**
     * Savol ichidagi matn: javob variantlari yoki savol/javob davomi.
     *
     * @param  array<string, mixed>  $block
     */
    private function consumeQuestionText(string $plain, string $rich, array $block, bool $firstLine): void
    {
        if ($plain === '') {
            return;
        }

        $segments = $this->splitOptions($plain, $rich);

        foreach ($segments as $segment) {
            if ($segment['label'] === null) {
                if ($this->question['options'] !== []) {
                    $this->appendToLastOption($segment['plain'], $segment['rich'], $block);
                } else {
                    $this->appendToBody($segment['plain'], $segment['rich'], $firstLine);
                }

                continue;
            }

            $this->question['options'][] = [
                'label' => $segment['label'],
                'plain' => $segment['plain'],
                'rich' => $segment['rich'],
                'marked' => $segment['marked'] || (bool) ($block['marked'] ?? false),
                'bold' => (bool) ($block['bold'] ?? false) && count($segments) === 1,
            ];
        }
    }

    /**
     * Qatorni javob variantlariga bo'ladi. Faqat kutilgan harf (A dan keyin B, ...) qabul qilinadi.
     *
     * @return list<array{label: string|null, plain: string, rich: string, marked: bool}>
     */
    private function splitOptions(string $plain, string $rich): array
    {
        $expectedIndex = count($this->question['options'] ?? []);
        $positions = [];

        // Qator boshidagi variant: "A)", "A.", "(A)", "*A)", kirill.
        if (preg_match('/^\s*([*+✓✔#]\s*)?\(?([A-FА-Е])\s*[).]\s*(.*)$/us', $plain, $m)) {
            $letter = self::CYRILLIC_OPTIONS[$m[2]] ?? $m[2];
            if ($letter === (self::OPTION_LETTERS[$expectedIndex] ?? null)) {
                $positions[] = ['offset' => 0, 'length' => mb_strlen($plain) - mb_strlen($m[3]), 'label' => $letter, 'marked' => $m[1] !== ''];
                $expectedIndex++;
            }
        }

        // Qator ichidagi keyingi variantlar: " B) ..." (faqat qavs bilan — "A. Navoiy" kabi ism bilan adashmaslik uchun).
        if (preg_match_all('/(?<=\s)([*+]\s*)?\(?([A-FА-Е])\s*\)\s*/u', $plain, $all, PREG_OFFSET_CAPTURE)) {
            foreach ($all[0] as $i => $match) {
                $letter = self::CYRILLIC_OPTIONS[$all[2][$i][0]] ?? $all[2][$i][0];
                if ($letter !== (self::OPTION_LETTERS[$expectedIndex] ?? null)) {
                    continue;
                }
                // Birinchi variant qator boshida bo'lmasa — faqat savol matnidan keyin "A)" bo'lsa qabul qilamiz.
                if ($positions === [] && $letter !== 'A' && $expectedIndex === 0) {
                    continue;
                }
                $offset = mb_strlen(substr($plain, 0, $match[1]));
                $positions[] = ['offset' => $offset, 'length' => mb_strlen($match[0]), 'label' => $letter, 'marked' => $all[1][$i][0] !== ''];
                $expectedIndex++;
            }
        }

        if ($positions === []) {
            return [['label' => null, 'plain' => $plain, 'rich' => $rich, 'marked' => false]];
        }

        // Bir qatorda yolg'iz "B)" (ichkarida) — bu ehtimol matn bo'lagi; kamida 2 ta yoki qator boshida bo'lishi kerak.
        if (count($positions) === 1 && $positions[0]['offset'] > 0) {
            return [['label' => null, 'plain' => $plain, 'rich' => $rich, 'marked' => false]];
        }

        $segments = [];
        if ($positions[0]['offset'] > 0) {
            $segments[] = [
                'label' => null,
                'plain' => trim(mb_substr($plain, 0, $positions[0]['offset'])),
                'rich' => trim(self::visibleSlice($rich, 0, $positions[0]['offset'])),
                'marked' => false,
            ];
        }

        foreach ($positions as $i => $position) {
            $start = $position['offset'] + $position['length'];
            $end = $positions[$i + 1]['offset'] ?? mb_strlen($plain);
            $optionPlain = trim(mb_substr($plain, $start, $end - $start));
            $optionRich = trim(self::visibleSlice($rich, $start, $end - $start));
            $marked = $position['marked'];
            if (preg_match('/\s*(\*|\(\s*to[\'‘’`ʻ]?g[\'‘’`ʻ]?ri\s*\)|✓|✔)\s*$/iu', $optionPlain, $tail)) {
                $marked = true;
                $optionPlain = trim(mb_substr($optionPlain, 0, mb_strlen($optionPlain) - mb_strlen($tail[0])));
                $optionRich = trim((string) preg_replace('/\s*(\*|\(\s*to[\'‘’`ʻ]?g[\'‘’`ʻ]?ri\s*\)|✓|✔)\s*((?:<\/[a-z]+>)*)\s*$/iu', '$2', $optionRich));
            }
            $segments[] = ['label' => $position['label'], 'plain' => $optionPlain, 'rich' => $optionRich, 'marked' => $marked];
        }

        return $segments;
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function appendToLastOption(string $plain, string $rich, array $block): void
    {
        $index = count($this->question['options']) - 1;
        $option = &$this->question['options'][$index];
        $option['plain'] = trim($option['plain'].' '.$plain);
        $option['rich'] = trim($option['rich'].' '.$rich);
        if (! ($block['bold'] ?? false)) {
            $option['bold'] = false;
        }
        unset($option);
    }

    private function appendToBody(string $plain, string $rich, bool $firstLine): void
    {
        $parts = &$this->question['body_parts'];
        $lastIndex = count($parts) - 1;

        if ($lastIndex >= 0 && $parts[$lastIndex]['type'] === 'text' && ! $firstLine && $this->continuesLine($parts[$lastIndex]['plain'], $plain)) {
            $parts[$lastIndex]['plain'] .= ' '.$plain;
            $parts[$lastIndex]['rich'] .= ' '.$rich;
        } else {
            $parts[] = ['type' => 'text', 'plain' => $plain, 'rich' => $rich];
        }
        unset($parts);
    }

    /**
     * PDF'da bitta gap bir necha qatorga bo'lingan bo'ladi: oldingi qator tinish belgisi bilan tugamagan
     * va keyingisi ro'yxat elementi bilan boshlanmagan bo'lsa — bir qatorga qo'shamiz.
     */
    private function continuesLine(string $previous, string $next): bool
    {
        if (preg_match('/^\s*(\d{1,2}|[a-zа-я])\s*[.)]\s/u', $next)) {
            return false;
        }
        if (preg_match('/[.:;?!»”"]\s*$/u', $previous)) {
            return (bool) preg_match('/^\p{Ll}/u', $next);
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function consumeTable(array $block): void
    {
        $rows = (array) ($block['rows'] ?? []);

        // Javoblar kaliti jadvali?
        if ($this->inKeySection || $this->looksLikeKeyTable($rows)) {
            $this->collectKeyFromTable($rows);

            return;
        }

        // Savol ichida, javoblardan oldin — savol matniga jadval sifatida.
        if ($this->question !== null && $this->question['options'] === []) {
            $this->question['body_parts'][] = ['type' => 'table', 'plain' => (string) $block['plain'], 'rich' => (string) $block['html']];

            return;
        }

        // Boshqa hollarda (masalan, butun test jadvalda) — katakchalarni qator sifatida o'qiymiz.
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                foreach (preg_split('/<br\s*\/?>/i', (string) $cell['rich']) ?: [] as $index => $richLine) {
                    $plainLine = html_entity_decode(strip_tags($richLine), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $this->consumeLine($plainLine, $richLine, ['gap_before' => false]);
                }
            }
        }
    }

    /**
     * @param  list<list<array{plain: string, rich: string}>>  $rows
     */
    private function looksLikeKeyTable(array $rows): bool
    {
        $pairs = 0;
        $cells = 0;
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                $cells++;
                $text = trim($cell['plain']);
                if (preg_match('/^(\d{1,3}\s*[-–.:)]?\s*)?[A-FА-Е]$/u', $text) || preg_match('/^\d{1,3}$/', $text)) {
                    $pairs++;
                }
            }
        }

        return $cells >= 6 && $pairs >= 0.8 * $cells;
    }

    /**
     * @param  list<list<array{plain: string, rich: string}>>  $rows
     */
    private function collectKeyFromTable(array $rows): void
    {
        $variant = $this->keyVariant ?? $this->currentVariantNumber();

        // "1-A" ko'rinishidagi katakchalar.
        $found = 0;
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                if (preg_match('/^(\d{1,3})\s*[-–.:)]?\s*([A-FА-Е])$/u', trim($cell['plain']), $m)) {
                    $this->answerKeys[(string) $variant][(int) $m[1]] = self::CYRILLIC_OPTIONS[$m[2]] ?? $m[2];
                    $found++;
                }
            }
        }
        if ($found > 0) {
            return;
        }

        // Raqamlar qatori + harflar qatori (yoki ustunlar).
        $count = count($rows);
        for ($r = 0; $r < $count - 1; $r++) {
            $numbers = array_map(static fn ($c) => trim($c['plain']), $rows[$r]);
            $letters = array_map(static fn ($c) => trim($c['plain']), $rows[$r + 1]);
            foreach ($numbers as $i => $number) {
                $letter = $letters[$i] ?? '';
                if (preg_match('/^\d{1,3}$/', $number) && preg_match('/^[A-FА-Е]$/u', $letter)) {
                    $this->answerKeys[(string) $variant][(int) $number] = self::CYRILLIC_OPTIONS[$letter] ?? $letter;
                }
            }
        }
        foreach ($rows as $row) {
            if (count($row) === 2 && preg_match('/^\d{1,3}$/', trim($row[0]['plain'])) && preg_match('/^[A-FА-Е]$/u', trim($row[1]['plain']))) {
                $letter = trim($row[1]['plain']);
                $this->answerKeys[(string) $variant][(int) trim($row[0]['plain'])] = self::CYRILLIC_OPTIONS[$letter] ?? $letter;
            }
        }
    }

    private function collectKeyPairs(string $plain, bool $header): int
    {
        $text = $plain;
        if ($header) {
            // Sarlavha qismini olib tashlaymiz, qolganida juftliklar bo'lishi mumkin.
            $text = (string) preg_replace('/^.*?(javoblar|kalit\w*|ответы|ключ\w*|answers?|variant|вариант)\b[^\d]*/iu', '', $plain);
        }

        $variant = $this->keyVariant ?? $this->currentVariantNumber();
        if (! preg_match_all('/(?<!\d)(\d{1,3})\s*[-–—.:)]?\s*([A-FА-Е])(?![\pL])/u', $text, $matches, PREG_SET_ORDER)) {
            return 0;
        }

        foreach ($matches as $match) {
            $this->answerKeys[(string) $variant][(int) $match[1]] = self::CYRILLIC_OPTIONS[$match[2]] ?? $match[2];
        }

        return count($matches);
    }

    private function isStandaloneKeyLine(string $plain): bool
    {
        if (! preg_match_all('/(?<!\d)(\d{1,3})\s*[-–—.:)]?\s*([A-FА-Е])(?![\pL])/u', $plain, $matches)) {
            return false;
        }

        $rest = (string) preg_replace('/(?<!\d)(\d{1,3})\s*[-–—.:)]?\s*([A-FА-Е])(?![\pL])/u', '', $plain);
        $restLetters = preg_match_all('/\pL/u', $rest);

        return count($matches[0]) >= 4 && $restLetters <= 3;
    }

    private function matchVariantHeader(string $plain): ?int
    {
        if (mb_strlen($plain) > 60) {
            return null;
        }

        if (preg_match('/^\s*(?:(\d{1,2})\s*[-–—.]?\s*(?:variant|вариант|variyant|вар\.)|(?:variant|вариант|variyant)\s*[-–—№#:.]?\s*(\d{1,2}))\b/iu', $plain, $m)) {
            return (int) (($m[1] ?? '') !== '' ? $m[1] : $m[2]);
        }

        return null;
    }

    private function matchKeyHeader(string $plain): bool
    {
        return mb_strlen($plain) <= 80
            && preg_match('/^\s*(javoblar(\s+kaliti)?|javob\s+kaliti|to[\'‘’`ʻ]?g[\'‘’`ʻ]?ri\s+javoblar|kalit(lar)?|ответы|ключ(и)?(\s+к\s+тест\w*)?|правильные\s+ответы|answers?(\s+key)?|answer\s+key)\b/iu', $plain) === 1;
    }

    /**
     * @return array{number: int, rest: string}|null
     */
    private function matchQuestionStart(string $plain): ?array
    {
        if (preg_match('/^\s*(\d{1,3})\s*[-–]?\s*savol\s*[.:)]?\s*(.*)$/iu', $plain, $m)
            || preg_match('/^\s*(?:savol|вопрос|question)\s*№?\s*(\d{1,3})\s*[.:)]?\s*(.*)$/iu', $plain, $m)
            || preg_match('/^\s*№?\s*(\d{1,3})\s*[.)]\s*(\S.*)$/u', $plain, $m)) {
            return ['number' => (int) $m[1], 'rest' => trim($m[2])];
        }

        return null;
    }

    /**
     * Raqamli qator yangi savolmi yoki savol ichidagi ro'yxatmi ("1. Tun chekindi.")?
     */
    private function acceptsNewQuestion(int $number, string $plain): bool
    {
        $hasPointMarker = preg_match('/^\s*\d{1,3}\s*[.)]\s*\(\s*[\pL]{1,3}\s*[-–—]\s*\d/u', $plain) === 1;

        if ($this->question === null) {
            $last = $this->lastQuestionNumber();

            // Birinchi savol yoki ketma-ketlik davomi.
            return $last === null || $number === $last + 1 || $hasPointMarker || $number === 1;
        }

        $current = (int) $this->question['number'];
        $hasOptions = count($this->question['options']) >= 2;

        if ($number === $current + 1 && ($hasOptions || $hasPointMarker)) {
            return true;
        }

        // Raqamlash 1 dan qayta boshlandi: yangi variant (sarlavhasiz).
        if ($number === 1 && $hasOptions && $current >= 3) {
            $this->closeQuestion();
            $this->autoVariantCounter++;
            $this->startVariant(null);
            $this->warnings[] = 'Savollar raqamlanishi 1 dan qayta boshlangan joylar alohida variant deb olindi — tekshirib chiqing.';

            return true;
        }

        return false;
    }

    private function openQuestion(int $number): void
    {
        if ($this->currentVariantIndex === null) {
            $this->startVariant(null);
        }

        $this->question = [
            'number' => $number,
            'body_parts' => [],
            'options' => [],
            'images' => $this->pendingImages,
            'source_points' => null,
            'level' => null,
        ];
        $this->pendingImages = [];
    }

    private function closeQuestion(): void
    {
        if ($this->question === null) {
            return;
        }

        $question = $this->question;
        $this->question = null;

        // Ball belgisi: "(B – 2)." yoki "(2 ball)".
        $first = $question['body_parts'][0] ?? null;
        if ($first !== null && $first['type'] === 'text') {
            if (preg_match('/^\s*\(\s*([\pL]{1,3})\s*[-–—]\s*(\d+(?:[.,]\d+)?)\s*(?:ball|b\.)?\s*\)\s*[.:]?\s*/u', $first['plain'], $m)) {
                $question['level'] = mb_strtoupper($m[1]);
                $question['source_points'] = (float) str_replace(',', '.', $m[2]);
                $question['body_parts'][0]['plain'] = mb_substr($first['plain'], mb_strlen($m[0]));
                $question['body_parts'][0]['rich'] = self::stripVisiblePrefix($first['rich'], mb_strlen($m[0]));
            } elseif (preg_match('/\(\s*(\d+(?:[.,]\d+)?)\s*ball\s*\)/iu', $first['plain'], $m)) {
                $question['source_points'] = (float) str_replace(',', '.', $m[1]);
            }
        }

        $question['body_parts'] = array_values(array_filter(
            $question['body_parts'],
            static fn (array $part): bool => trim($part['plain']) !== '' || $part['type'] === 'table'
        ));

        if ($question['body_parts'] === [] && $question['options'] === []) {
            return;
        }

        // Faqat bitta javob qalin yoki rang/marker bilan ajratilgan bo'lsa — belgilangan deb olamiz.
        $options = $question['options'];
        if (count($options) >= 2 && count(array_filter($options, static fn ($o) => $o['marked'])) === 0) {
            $bold = array_keys(array_filter($options, static fn ($o) => $o['bold'] || self::fullyWrapped($o['rich'], 'b')));
            if (count($bold) === 1) {
                $question['options'][$bold[0]]['marked'] = true;
            }
        }

        $this->variants[$this->currentVariantIndex]['questions'][] = $question;
    }

    private function startVariant(?int $number): void
    {
        // Bir xil raqamli variant qayta uchrasa — mavjudiga davom ettiramiz.
        if ($number !== null) {
            foreach ($this->variants as $index => $variant) {
                if ($variant['number'] === $number) {
                    $this->currentVariantIndex = $index;

                    return;
                }
            }
        }

        // Variantsiz boshlangan savollar keyin raqamsiz yangi variant ochilsa — birinchisiga 1 raqamini beramiz.
        if ($number === null && $this->variants !== [] && $this->autoVariantCounter > 0) {
            foreach ($this->variants as $index => $variant) {
                if ($variant['number'] === null) {
                    $this->variants[$index]['number'] = $index + 1;
                }
            }
            $number = count($this->variants) + 1;
        }

        $this->variants[] = ['number' => $number, 'questions' => []];
        $this->currentVariantIndex = count($this->variants) - 1;
    }

    private function currentVariantNumber(): ?int
    {
        return $this->currentVariantIndex === null ? null : $this->variants[$this->currentVariantIndex]['number'];
    }

    private function currentVariantQuestions(): int
    {
        return $this->currentVariantIndex === null ? 0 : count($this->variants[$this->currentVariantIndex]['questions']);
    }

    private function lastQuestionNumber(): ?int
    {
        if ($this->currentVariantIndex === null) {
            return null;
        }
        $questions = $this->variants[$this->currentVariantIndex]['questions'];

        return $questions === [] ? null : (int) end($questions)['number'];
    }

    /**
     * @param  list<array<string, mixed>>  $variants
     */
    private function applyAnswerKeys(array &$variants): void
    {
        if ($this->answerKeys === []) {
            return;
        }

        foreach ($variants as &$variant) {
            $key = $this->answerKeys[(string) $variant['number']]
                ?? (count($variants) === 1 ? ($this->answerKeys[''] ?? reset($this->answerKeys)) : ($this->answerKeys[''] ?? null));
            if (! is_array($key)) {
                continue;
            }
            foreach ($variant['questions'] as &$question) {
                $letter = $key[(int) $question['number']] ?? null;
                if ($letter !== null) {
                    $question['key_label'] = $letter;
                }
            }
            unset($question);
        }
        unset($variant);
    }

    /**
     * HTML'dagi ko'rinadigan dastlabki $count belgini olib tashlaydi (teglar saqlanadi).
     */
    public static function stripVisiblePrefix(string $html, int $count): string
    {
        if ($count <= 0) {
            return $html;
        }

        return trim(self::visibleSlice($html, $count, PHP_INT_MAX, true));
    }

    /**
     * HTML'dan ko'rinadigan belgilar bo'yicha bo'lak qirqadi; ochiq qolgan teglar yopiladi.
     */
    public static function visibleSlice(string $html, int $start, int $length, bool $keepLeadingTags = false): string
    {
        $tokens = preg_split('/(<[^>]+>|&[#a-zA-Z0-9]+;)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [];
        $position = 0;
        $end = $length === PHP_INT_MAX ? PHP_INT_MAX : $start + $length;
        $out = '';
        /** @var list<array{name: string, token: string, emitted: bool}> $open */
        $open = [];

        $emitText = static function (string $text) use (&$out, &$open): void {
            // Bo'lak oldin ochilgan teglar ichida boshlansa — ularni qayta ochamiz.
            foreach ($open as $i => $tag) {
                if (! $tag['emitted']) {
                    $out .= $tag['token'];
                    $open[$i]['emitted'] = true;
                }
            }
            $out .= $text;
        };

        foreach ($tokens as $token) {
            if ($token[0] === '<') {
                if (preg_match('#^</\s*([a-z0-9]+)#i', $token, $m)) {
                    $name = strtolower($m[1]);
                    for ($i = count($open) - 1; $i >= 0; $i--) {
                        if ($open[$i]['name'] === $name) {
                            if ($open[$i]['emitted'] && $position <= $end) {
                                $out .= $token;
                            }
                            array_splice($open, $i, 1);
                            break;
                        }
                    }
                } elseif (preg_match('#^<\s*([a-z0-9]+)#i', $token, $m)) {
                    $name = strtolower($m[1]);
                    $inRange = $position >= $start && $position < $end;
                    if ($name === 'br' || str_ends_with($token, '/>')) {
                        if ($inRange && $out !== '') {
                            $out .= $token;
                        }
                    } else {
                        $open[] = ['name' => $name, 'token' => $token, 'emitted' => false];
                    }
                }

                continue;
            }

            $chars = $token[0] === '&' ? 1 : mb_strlen($token);
            $from = max(0, $start - $position);
            $to = min($chars, $end - $position);
            if ($to > $from) {
                $emitText($token[0] === '&' ? $token : mb_substr($token, $from, $to - $from));
            }
            $position += $chars;
        }

        return self::balance($out);
    }
    private static function balance(string $html): string
    {
        $stack = [];
        $result = (string) preg_replace_callback('#<(/?)([a-z0-9]+)[^>]*>#i', static function ($m) use (&$stack) {
            $name = strtolower($m[2]);
            if ($name === 'br' || str_ends_with($m[0], '/>')) {
                return $m[0];
            }
            if ($m[1] === '') {
                $stack[] = $name;

                return $m[0];
            }
            $index = array_search($name, array_reverse($stack, true), true);
            if ($index === false) {
                return '';
            }
            array_splice($stack, (int) $index, 1);

            return $m[0];
        }, $html);

        foreach (array_reverse($stack) as $name) {
            $result .= '</'.$name.'>';
        }

        return $result;
    }

    private static function fullyWrapped(string $html, string $tag): bool
    {
        $html = trim($html);

        return $html !== '' && preg_match('#^<'.$tag.'>.*</'.$tag.'>$#us', $html) === 1
            && trim(strip_tags((string) preg_replace('#<'.$tag.'>.*?</'.$tag.'>#us', '', $html))) === '';
    }
}
