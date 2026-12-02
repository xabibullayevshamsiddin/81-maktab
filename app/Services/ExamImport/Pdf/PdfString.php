<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF satri (literal "(...)" yoki hex "<...>") — xom baytlar.
 */
final class PdfString
{
    public function __construct(public readonly string $bytes, public readonly bool $hex = false) {}
}
