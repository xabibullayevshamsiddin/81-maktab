<?php

namespace Tests\Support;

use App\Services\ExamImport\Pdf\PdfCrypt;
use ZipArchive;

/**
 * Testlar uchun kichik PDF va DOCX fayllar yasash (tashqi kutubxonalarsiz).
 */
trait BuildsImportFiles
{
    /**
     * @param  list<array{0: string, 1: float, 2: float, 3?: string}>  $lines  [matn, x, y, shrift (F1|F2)]
     * @param  list<array{0: float, 1: float, 2: float, 3: float}>  $rects  jadval chegaralari (re f)
     */
    protected function makePdf(array $lines, array $rects = [], bool $encrypt = false, ?string $watermark = null): string
    {
        $content = '';
        foreach ($rects as [$x, $y, $w, $h]) {
            $content .= sprintf("%.2F %.2F %.2F %.2F re f\n", $x, $y, $w, $h);
        }
        foreach ($lines as $line) {
            [$text, $x, $y] = $line;
            $font = $line[3] ?? 'F1';
            $encoded = (string) mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $encoded);
            $content .= "BT /{$font} 12 Tf 1 0 0 1 {$x} {$y} Tm ({$escaped}) Tj ET\n";
        }
        if ($watermark !== null) {
            // Diagonal (45°) suv belgisi — ajratishda tashlab yuborilishi kerak.
            $content .= "BT /F1 40 Tf 0.7071 0.7071 -0.7071 0.7071 150 300 Tm ({$watermark}) Tj ET\n";
        }

        $stream = (string) gzcompress($content);
        $id = str_repeat("\x11", 16);
        $key = null;
        if ($encrypt) {
            $o = str_repeat("\x22", 32);
            $p = -4;
            $padding = "\x28\xBF\x4E\x5E\x4E\x75\x8A\x41\x64\x00\x4E\x56\xFF\xFA\x01\x08\x2E\x2E\x00\xB6\xD0\x68\x3E\x80\x2F\x0C\xA9\xFE\x64\x53\x69\x7A";
            $key = substr(md5($padding.$o.pack('V', $p & 0xFFFFFFFF).$id, true), 0, 5);
            $objectKey = substr(md5($key.substr(pack('V', 5), 0, 3)."\0\0", true), 0, 10);
            $stream = PdfCrypt::rc4($objectKey, $stream);
        }

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 6 0 R >> >> /Contents 5 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Length '.strlen($stream)." /Filter /FlateDecode >>\nstream\n".$stream."\nendstream",
            6 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>',
        ];
        if ($encrypt) {
            $objects[7] = '<< /Filter /Standard /V 1 /R 2 /O <'.bin2hex(str_repeat("\x22", 32)).'> /U <'.bin2hex(str_repeat("\x33", 32)).'> /P -4 >>';
        }

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1).' /Root 1 0 R /ID [<'.bin2hex($id).'> <'.bin2hex($id).'>]'
            .($encrypt ? ' /Encrypt 7 0 R' : '')." >>\nstartxref\n{$xref}\n%%EOF\n";

        return $pdf;
    }

    /**
     * Oddiy DOCX: paragraflar (avtomatik raqamlash bilan), jadval, formula va qalin (belgilangan) javob.
     *
     * @param  list<string>  $bodyXml  w:body ichidagi elementlar (w:p / w:tbl)
     */
    protected function makeDocx(array $bodyXml, ?string $numberingXml = null): string
    {
        $path = tempnam(sys_get_temp_dir(), 'docx');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
        $zip->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"></Relationships>');
        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:m="http://schemas.openxmlformats.org/officeDocument/2006/math" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<w:body>'.implode('', $bodyXml).'</w:body></w:document>');
        if ($numberingXml !== null) {
            $zip->addFromString('word/numbering.xml', $numberingXml);
        }
        $zip->close();

        $bytes = (string) file_get_contents($path);
        @unlink($path);

        return $bytes;
    }

    protected function docxParagraph(string $text, bool $bold = false, ?array $numPr = null): string
    {
        $pPr = $numPr === null ? '' : '<w:pPr><w:numPr><w:ilvl w:val="'.$numPr[1].'"/><w:numId w:val="'.$numPr[0].'"/></w:numPr></w:pPr>';
        $rPr = $bold ? '<w:rPr><w:b/></w:rPr>' : '';

        return '<w:p>'.$pPr.'<w:r>'.$rPr.'<w:t xml:space="preserve">'.htmlspecialchars($text, ENT_XML1).'</w:t></w:r></w:p>';
    }
}
