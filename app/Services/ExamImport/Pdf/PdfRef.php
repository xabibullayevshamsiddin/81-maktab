<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF bilvosita havolasi: "12 0 R".
 */
final class PdfRef
{
    public function __construct(public readonly int $num, public readonly int $gen = 0) {}
}
