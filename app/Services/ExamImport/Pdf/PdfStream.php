<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF oqimi: lug'at + xom (shifrlangan/siqilgan bo'lishi mumkin) ma'lumot.
 */
final class PdfStream
{
    /**
     * @param  array<string, mixed>  $dict
     */
    public function __construct(
        public readonly array $dict,
        public readonly string $raw,
        public readonly int $num = 0,
        public readonly int $gen = 0,
    ) {}
}
