<?php

namespace App\Services\ExamImport\Extractors;

use App\Services\ExamImport\ExtractedDocument;

/**
 * Oddiy matn (.txt) -> ExtractedDocument. Kodirovka (UTF-8/UTF-16/Windows-1251) aniqlanadi,
 * "| a | b |" ko'rinishidagi Markdown jadvallar HTML jadvalga aylantiriladi.
 */
class TextExtractor
{
    public function extract(string $bytes, string $fileName = ''): ExtractedDocument
    {
        $text = self::toUtf8($bytes);
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = explode("\n", $text);

        $blocks = [];
        $gap = false;
        $tableBuffer = [];

        $flushTable = function () use (&$tableBuffer, &$blocks, &$gap): void {
            if ($tableBuffer === []) {
                return;
            }
            $rows = [];
            foreach ($tableBuffer as $line) {
                $cells = array_map('trim', explode('|', trim(trim($line), '|')));
                if (count(array_filter($cells, static fn ($c) => preg_match('/^:?-{2,}:?$/', $c) !== 1)) === 0) {
                    continue; // |---|---| ajratgich qatori
                }
                $rows[] = $cells;
            }
            $html = '<table>';
            $outRows = [];
            foreach ($rows as $cells) {
                $html .= '<tr>';
                $outCells = [];
                foreach ($cells as $cell) {
                    $escaped = htmlspecialchars($cell, ENT_QUOTES, 'UTF-8');
                    $html .= '<td>'.$escaped.'</td>';
                    $outCells[] = ['plain' => $cell, 'rich' => $escaped];
                }
                $html .= '</tr>';
                $outRows[] = $outCells;
            }
            $html .= '</table>';
            $blocks[] = [
                'type' => 'table',
                'html' => $html,
                'rich' => $html,
                'plain' => implode("\n", array_map(static fn ($r) => implode("\t", $r), $rows)),
                'rows' => $outRows,
                'cells' => null,
                'gap_before' => $gap,
            ];
            $gap = false;
            $tableBuffer = [];
        };

        foreach ($lines as $line) {
            $trimmed = trim((string) preg_replace('/[ \x{00A0}]+/u', ' ', $line));
            if ($trimmed === '') {
                $flushTable();
                $gap = true;

                continue;
            }

            if (substr_count($trimmed, '|') >= 2 && str_starts_with($trimmed, '|')) {
                $tableBuffer[] = $trimmed;

                continue;
            }
            $flushTable();

            $blocks[] = [
                'type' => 'text',
                'plain' => $trimmed,
                'rich' => htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8'),
                'cells' => null,
                'gap_before' => $gap,
                'bold' => false,
                'marked' => false,
            ];
            $gap = false;
        }
        $flushTable();

        return new ExtractedDocument('txt', $blocks, [], 0, null, null, [], $fileName);
    }

    public static function toUtf8(string $bytes): string
    {
        if (str_starts_with($bytes, "\xEF\xBB\xBF")) {
            return substr($bytes, 3);
        }
        if (str_starts_with($bytes, "\xFF\xFE")) {
            return (string) mb_convert_encoding(substr($bytes, 2), 'UTF-8', 'UTF-16LE');
        }
        if (str_starts_with($bytes, "\xFE\xFF")) {
            return (string) mb_convert_encoding(substr($bytes, 2), 'UTF-8', 'UTF-16BE');
        }
        if (mb_check_encoding($bytes, 'UTF-8')) {
            return $bytes;
        }

        // Eski Windows fayllari (kirill) — CP1251.
        $converted = @iconv('Windows-1251', 'UTF-8//IGNORE', $bytes);

        return is_string($converted) && $converted !== '' ? $converted : (string) mb_convert_encoding($bytes, 'UTF-8', 'ISO-8859-1');
    }
}
