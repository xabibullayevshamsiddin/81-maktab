<?php

namespace App\Services\ExamImport\Pdf;

/**
 * PDF Standard Security Handler — bo'sh foydalanuvchi paroli bilan shifrlangan fayllarni o'qish.
 *
 * Ko'p o'quv materiallari (eMaktab va h.k.) faqat "egasi" paroli bilan cheklanadi:
 * fayl ochiladi, lekin oqimlar RC4/AES bilan shifrlangan. Bu klass V1–V5 (R2–R6) ni qo'llab-quvvatlaydi.
 */
final class PdfCrypt
{
    private const PADDING = "\x28\xBF\x4E\x5E\x4E\x75\x8A\x41\x64\x00\x4E\x56\xFF\xFA\x01\x08"
        ."\x2E\x2E\x00\xB6\xD0\x68\x3E\x80\x2F\x0C\xA9\xFE\x64\x53\x69\x7A";

    private string $fileKey = '';

    /** rc4 | aesv2 | aesv3 | none */
    private string $streamMethod = 'rc4';

    private int $keyLength = 5;

    private bool $usable = true;

    /**
     * @param  array<string, mixed>  $encrypt  /Encrypt lug'ati (havolalar yechilgan)
     */
    public function __construct(array $encrypt, string $firstId)
    {
        $filter = (string) ($encrypt['Filter'] ?? 'Standard');
        $v = (int) ($encrypt['V'] ?? 0);
        $r = (int) ($encrypt['R'] ?? 2);
        $o = $this->bytes($encrypt['O'] ?? '');
        $u = $this->bytes($encrypt['U'] ?? '');
        $p = (int) ($encrypt['P'] ?? 0);
        $encryptMetadata = ($encrypt['EncryptMetadata'] ?? true) !== false;

        if ($filter !== 'Standard') {
            $this->usable = false;

            return;
        }

        $length = (int) ($encrypt['Length'] ?? 40);
        $this->keyLength = $v === 1 ? 5 : max(5, min(16, intdiv($length ?: 40, 8)));

        if ($v >= 4) {
            $stmF = (string) ($encrypt['StmF'] ?? 'Identity');
            $cf = is_array($encrypt['CF'] ?? null) ? $encrypt['CF'] : [];
            $method = is_array($cf[$stmF] ?? null) ? (string) ($cf[$stmF]['CFM'] ?? 'None') : 'None';
            $this->streamMethod = match ($method) {
                'AESV2' => 'aesv2',
                'AESV3' => 'aesv3',
                'V2' => 'rc4',
                default => $stmF === 'Identity' ? 'none' : 'rc4',
            };
            if (is_array($cf[$stmF] ?? null) && isset($cf[$stmF]['Length']) && $this->streamMethod === 'rc4') {
                $cfLength = (int) $cf[$stmF]['Length'];
                // Length ba'zan baytda (16), ba'zan bitda (128) yoziladi.
                $this->keyLength = max(5, min(16, $cfLength > 16 ? intdiv($cfLength, 8) : $cfLength));
            }
            if ($this->streamMethod === 'aesv2') {
                $this->keyLength = 16;
            }
        }

        if ($r >= 5) {
            $this->streamMethod = 'aesv3';
            $this->fileKey = $this->computeKeyR6($r, $u, $this->bytes($encrypt['UE'] ?? ''));
            $this->usable = $this->fileKey !== '';

            return;
        }

        $this->fileKey = $this->computeKeyR4($r, $o, $p, $firstId, $encryptMetadata);
    }

    public function usable(): bool
    {
        return $this->usable;
    }

    public function decryptStream(string $data, int $num, int $gen): string
    {
        if (! $this->usable || $this->streamMethod === 'none' || $data === '') {
            return $data;
        }

        if ($this->streamMethod === 'aesv3') {
            return $this->aesDecrypt($data, $this->fileKey, 'aes-256-cbc');
        }

        $objectKey = $this->objectKey($num, $gen, $this->streamMethod === 'aesv2');

        if ($this->streamMethod === 'aesv2') {
            return $this->aesDecrypt($data, $objectKey, 'aes-128-cbc');
        }

        return self::rc4($objectKey, $data);
    }

    private function objectKey(int $num, int $gen, bool $aes): string
    {
        $material = $this->fileKey
            .substr(pack('V', $num), 0, 3)
            .substr(pack('V', $gen), 0, 2)
            .($aes ? 'sAlT' : '');

        return substr(md5($material, true), 0, min($this->keyLength + 5, 16));
    }

    private function computeKeyR4(int $r, string $o, int $p, string $firstId, bool $encryptMetadata): string
    {
        $input = self::PADDING
            .substr(str_pad($o, 32, "\0"), 0, 32)
            .pack('V', $p & 0xFFFFFFFF)
            .$firstId;

        if ($r >= 4 && ! $encryptMetadata) {
            $input .= "\xFF\xFF\xFF\xFF";
        }

        $hash = md5($input, true);
        $n = $r === 2 ? 5 : $this->keyLength;

        if ($r >= 3) {
            for ($i = 0; $i < 50; $i++) {
                $hash = md5(substr($hash, 0, $n), true);
            }
        }

        return substr($hash, 0, $n);
    }

    /**
     * AES-256 (R5/R6) — bo'sh foydalanuvchi paroli uchun fayl kaliti (Algorithm 2.A).
     */
    private function computeKeyR6(int $r, string $u, string $ue): string
    {
        if (strlen($u) < 48 || strlen($ue) < 32) {
            return '';
        }

        $keySalt = substr($u, 40, 8);
        $intermediate = $r >= 6
            ? $this->hash2B('', $keySalt, '')
            : hash('sha256', $keySalt, true);

        $key = openssl_decrypt(substr($ue, 0, 32), 'aes-256-cbc', $intermediate, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, str_repeat("\0", 16));

        return is_string($key) ? $key : '';
    }

    /**
     * ISO 32000-2 Algorithm 2.B.
     */
    private function hash2B(string $password, string $salt, string $userKey): string
    {
        $k = hash('sha256', $password.$salt.$userKey, true);
        $round = 0;

        while (true) {
            $k1 = str_repeat($password.$k.$userKey, 64);
            $e = openssl_encrypt($k1, 'aes-128-cbc', substr($k, 0, 16), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, substr($k, 16, 16));
            if (! is_string($e)) {
                return $k;
            }

            $mod = 0;
            for ($i = 0; $i < 16; $i++) {
                $mod += ord($e[$i]);
            }
            $k = match ($mod % 3) {
                0 => hash('sha256', $e, true),
                1 => hash('sha384', $e, true),
                default => hash('sha512', $e, true),
            };

            $round++;
            if ($round >= 64 && ord($e[strlen($e) - 1]) <= $round - 32) {
                break;
            }
        }

        return substr($k, 0, 32);
    }

    private function aesDecrypt(string $data, string $key, string $cipher): string
    {
        if (strlen($data) < 32) {
            return '';
        }

        $iv = substr($data, 0, 16);
        $body = substr($data, 16);
        $plain = openssl_decrypt($body, $cipher, $key, OPENSSL_RAW_DATA, $iv);
        if (is_string($plain)) {
            return $plain;
        }

        // To'ldirish (padding) buzilgan bo'lsa — qo'lda olib tashlaymiz.
        $plain = openssl_decrypt($body, $cipher, $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
        if (! is_string($plain) || $plain === '') {
            return '';
        }
        $pad = ord($plain[strlen($plain) - 1]);

        return $pad > 0 && $pad <= 16 ? substr($plain, 0, -$pad) : $plain;
    }

    public static function rc4(string $key, string $data): string
    {
        $s = range(0, 255);
        $keyLength = strlen($key);
        if ($keyLength === 0) {
            return $data;
        }

        $j = 0;
        for ($i = 0; $i < 256; $i++) {
            $j = ($j + $s[$i] + ord($key[$i % $keyLength])) & 0xFF;
            [$s[$i], $s[$j]] = [$s[$j], $s[$i]];
        }

        $i = $j = 0;
        $out = '';
        $length = strlen($data);
        for ($n = 0; $n < $length; $n++) {
            $i = ($i + 1) & 0xFF;
            $j = ($j + $s[$i]) & 0xFF;
            [$s[$i], $s[$j]] = [$s[$j], $s[$i]];
            $out .= chr(ord($data[$n]) ^ $s[($s[$i] + $s[$j]) & 0xFF]);
        }

        return $out;
    }

    private function bytes(mixed $value): string
    {
        return $value instanceof PdfString ? $value->bytes : (is_string($value) ? $value : '');
    }
}
