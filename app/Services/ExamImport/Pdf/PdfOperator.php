<?php

namespace App\Services\ExamImport\Pdf;

/**
 * Kontent oqimidagi operator (Tj, TJ, Td, BT, ...) yoki noma'lum kalit so'z.
 */
final class PdfOperator
{
    public function __construct(public readonly string $name) {}
}
