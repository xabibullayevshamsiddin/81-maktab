<?php

namespace App\Services\ExamImport\Extractors;

use App\Services\ExamImport\ExtractedDocument;
use App\Services\ExamImport\Pdf\PdfDocument;
use App\Services\ExamImport\Pdf\PdfTextExtractor;

/**
 * PDF -> ExtractedDocument. Sahifalar bo'yicha ajratilgan qatorlarni bitta oqimga birlashtiradi,
 * har sahifada takrorlanuvchi sarlavha/pastki yozuv va sahifa raqamlarini olib tashlaydi,
 * sahifa chegarasida bo'lingan jadvallarni qayta qo'shadi.
 */
class PdfExtractor
{
    public function extract(string $bytes, string $fileName = ''): ExtractedDocument
    {
        $warnings = [];

        try {
            $document = new PdfDocument($bytes);
        } catch (\Throwable) {
            return new ExtractedDocument('pdf', [], [], 0, $bytes, 'application/pdf', ['PDF faylni o‘qib bo‘lmadi.'], $fileName);
        }

        if (! $document->canDecrypt()) {
            $warnings[] = 'PDF parol bilan himoyalangan, matnni ajratib bo‘lmadi.';
        }

        $result = (new PdfTextExtractor($document, (int) config('exam_import.max_pdf_pages', 80)))->extract();
        $pages = $result['pages'];

        $repeated = $this->repeatedLines($pages);
        $blocks = [];

        foreach ($pages as $page) {
            foreach ($page['lines'] as $line) {
                if ($line['type'] === 'text') {
                    $key = $this->lineKey($line['plain']);
                    if (isset($repeated[$key]) || preg_match('/^\s*(-?\s*\d{1,3}\s*-?|\d{1,3}\s*\/\s*\d{1,3}|sahifa\s*\d+|page\s*\d+)\s*$/iu', $line['plain'])) {
                        continue;
                    }
                }

                $previous = $blocks === [] ? null : $blocks[count($blocks) - 1];
                if ($line['type'] === 'table' && $previous !== null && $previous['type'] === 'table'
                    && ($previous['page'] ?? 0) !== ($line['page'] ?? 0)
                    && $this->columnCount($previous) === $this->columnCount($line)) {
                    $blocks[count($blocks) - 1] = $this->mergeTables($previous, $line);

                    continue;
                }

                $blocks[] = $line;
            }
        }

        return new ExtractedDocument(
            'pdf',
            $blocks,
            $result['images'],
            $result['page_count'],
            $bytes,
            'application/pdf',
            $warnings,
            $fileName,
        );
    }

    /**
     * Sahifalarning yarmidan ko'pida bir xil turgan qisqa qatorlar (sarlavha/pastki yozuv).
     *
     * @param  list<array<string, mixed>>  $pages
     * @return array<string, true>
     */
    private function repeatedLines(array $pages): array
    {
        if (count($pages) < 3) {
            return [];
        }

        $counts = [];
        foreach ($pages as $page) {
            $seen = [];
            foreach ($page['lines'] as $line) {
                if ($line['type'] !== 'text' || mb_strlen($line['plain']) > 80) {
                    continue;
                }
                $key = $this->lineKey($line['plain']);
                if ($key === '' || isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        $threshold = max(3, (int) ceil(count($pages) * 0.6));
        $repeated = [];
        foreach ($counts as $key => $count) {
            // Variant javoblari ("A) 1, 2") ko'p sahifada uchrashi mumkin — ularni saqlaymiz.
            if ($count >= $threshold && ! preg_match('/^[a-dа-г]\)/u', $key)) {
                $repeated[$key] = true;
            }
        }

        return $repeated;
    }

    private function lineKey(string $plain): string
    {
        $key = mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', $plain)));

        // Sahifa raqami o'zgaradi — raqamlarsiz solishtiramiz.
        return trim((string) preg_replace('/\d+/u', '#', $key));
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function columnCount(array $table): int
    {
        return max(array_map('count', $table['rows'] ?: [[]]));
    }

    /**
     * @param  array<string, mixed>  $first
     * @param  array<string, mixed>  $second
     * @return array<string, mixed>
     */
    private function mergeTables(array $first, array $second): array
    {
        $first['html'] = preg_replace('#</table>$#', '', (string) $first['html'])
            .preg_replace('#^<table>#', '', (string) $second['html']);
        $first['rich'] = $first['html'];
        $first['plain'] = trim($first['plain']."\n".$second['plain']);
        $first['rows'] = array_merge($first['rows'], $second['rows']);
        $first['page'] = $second['page'];

        return $first;
    }
}
