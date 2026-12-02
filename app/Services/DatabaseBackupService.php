<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Exam;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use PDO;

/**
 * Pure-PHP PDO database backup service (.sql.gz) + Telegram delivery.
 * Works reliably on EliteHost Docker containers without requiring `mysqldump` or `exec()`.
 */
class DatabaseBackupService
{
    /** Avtomatik zaxira vaqti (Asia/Tashkent). Faqat 04:00–04:59 oralig'ida, kuniga 1 marta. */
    public const BACKUP_TIME = '04:00';

    /** Avtomatik zaxira oynasi tugash vaqti (Asia/Tashkent). */
    public const BACKUP_WINDOW_END = '05:00';

    /** Telegramga zaxira yuborishga ruxsat etilgan yagona triggerlar (kunlik 04:00 jadval). */
    private const ALLOWED_TRIGGERS = ['scheduled', 'cron'];

    /** Ephemeral tables whose schema is backed up, while transient rows are skipped. */
    private const SKIP_DATA_TABLES = [
        'sessions',
        'cache',
        'cache_locks',
        'telescope_entries',
        'telescope_entries_tags',
        'telescope_monitoring',
    ];

    /** Keep latest N local archives in storage/app/backups to prevent disk bloat. */
    private const MAX_LOCAL_BACKUPS = 7;

    /** Telegram Bot API upload limit (50 MB; leave small safety margin). */
    private const TELEGRAM_MAX_BYTES = 49 * 1024 * 1024;

    public function __construct(
        private TelegramService $telegram,
    ) {}

    /**
     * Create a compressed `.sql.gz` backup of the active database connection.
     *
     * @return array{
     *   path: string,
     *   filename: string,
     *   database: string,
     *   driver: string,
     *   tables: int,
     *   rows: int,
     *   raw_bytes: int,
     *   compressed_bytes: int,
     *   duration_ms: int,
     *   created_at: string
     * }
     */
    public function createBackup(): array
    {
        $startedAt = microtime(true);
        $now = now('Asia/Tashkent');

        $connectionName = (string) config('database.default', 'mysql');
        $connection = DB::connection($connectionName);
        $driver = (string) $connection->getDriverName();
        $databaseName = (string) ($connection->getDatabaseName() ?: $connectionName);
        $pdo = $connection->getPdo();

        $backupDir = storage_path('app/backups');
        if (! is_dir($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $safeDb = preg_replace('/[^A-Za-z0-9_-]+/', '_', basename($databaseName)) ?: 'database';
        $filename = sprintf('81-maktab_%s_%s.sql.gz', $safeDb, $now->format('Y-m-d_H-i-s'));
        $filePath = $backupDir.DIRECTORY_SEPARATOR.$filename;

        $gz = gzopen($filePath, 'wb9');
        if ($gz === false) {
            throw new \RuntimeException("Backup faylini yaratib bo'lmadi: {$filePath}");
        }

        $rawBytes = 0;
        $tableCount = 0;
        $totalRows = 0;

        $write = static function (string $chunk) use ($gz, &$rawBytes): void {
            if ($chunk === '') {
                return;
            }
            $rawBytes += strlen($chunk);
            gzwrite($gz, $chunk);
        };

        try {
            $write("-- ============================================================\n");
            $write("-- 81-IDUM Database Backup\n");
            $write('-- Generated (Asia/Tashkent): '.$now->format('Y-m-d H:i:s')."\n");
            $write("-- Driver: {$driver} | Database: {$databaseName}\n");
            $write("-- ============================================================\n\n");

            if ($driver === 'mysql') {
                $write("SET NAMES utf8mb4;\n");
                $write("SET TIME_ZONE = '+05:00';\n");
                $write("SET FOREIGN_KEY_CHECKS = 0;\n");
                $write("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

                [$tableCount, $totalRows] = $this->dumpMysql($pdo, $write);

                $write("\nSET FOREIGN_KEY_CHECKS = 1;\n");
            } elseif ($driver === 'sqlite') {
                $write("PRAGMA foreign_keys = OFF;\n");
                $write("BEGIN TRANSACTION;\n\n");

                [$tableCount, $totalRows] = $this->dumpSqlite($pdo, $write);

                $write("\nCOMMIT;\n");
                $write("PRAGMA foreign_keys = ON;\n");
            } else {
                throw new \RuntimeException("Qo'llab-quvvatlanmaydigan DB drayveri: {$driver}");
            }
        } catch (\Throwable $e) {
            gzclose($gz);
            @unlink($filePath);
            throw $e;
        }

        gzclose($gz);
        $this->pruneOldLocalBackups($backupDir);

        $compressedBytes = (int) (@filesize($filePath) ?: 0);
        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

        return [
            'path' => $filePath,
            'filename' => $filename,
            'database' => $databaseName,
            'driver' => $driver,
            'tables' => $tableCount,
            'rows' => $totalRows,
            'raw_bytes' => $rawBytes,
            'compressed_bytes' => $compressedBytes,
            'duration_ms' => $durationMs,
            'created_at' => $now->format('d.m.Y H:i:s'),
        ];
    }

    /**
     * Kunlik avtomatik baza zaxirasini yaratib, FAQAT super admin Telegram chatiga yuborish.
     *
     * Qoidalar:
     *  - faqat avtomatik triggerlar ("scheduled", "cron") ruxsat etiladi — qo'lda/qo'shimcha zaxiralar yo'q;
     *  - faqat soat 04:00 (Toshkent) dan keyin va kuniga 1 marta (muvaffaqiyatli zaxiradan keyin qayta olinmaydi);
     *  - faqat production serverdan (lokal/test muhitdan hech narsa yuborilmaydi);
     *  - qabul qiluvchi doim TELEGRAM_ADMIN_CHAT_ID (super admin); $chatId parametri e'tiborga olinmaydi.
     *
     * @return array{ok: bool, message: string, skipped?: bool, meta?: array<string,mixed>}
     */
    public function sendBackupToTelegram(?int $chatId = null, string $trigger = 'scheduled'): array
    {
        if (! in_array($trigger, self::ALLOWED_TRIGGERS, true)) {
            return [
                'ok' => false,
                'message' => "Qo'shimcha zaxira o'chirilgan: baza zaxirasi faqat har kuni ".self::BACKUP_TIME.' da avtomatik olinadi va faqat super adminga yuboriladi.',
            ];
        }

        if (! $this->telegram->adminNotificationsEnabled()) {
            return [
                'ok' => false,
                'message' => "Zaxira faqat production serverdan yuboriladi (lokal/test muhitda o'chirilgan).",
            ];
        }

        $enabledSetting = SiteSetting::get('telegram_backup_enabled', null);
        $backupEnabled = $enabledSetting !== null
            ? $enabledSetting === '1'
            : (bool) config('telegram.backup_enabled', true);
        if (! $backupEnabled) {
            return ['ok' => false, 'message' => "Avtomatik baza zaxirasi o'chirib qo'yilgan."];
        }

        $targetChatId = $this->telegram->resolveAdminChatId();
        if ($targetChatId === null) {
            return [
                'ok' => false,
                'message' => 'TELEGRAM_ADMIN_CHAT_ID sozlanmagan.',
            ];
        }

        $now = now('Asia/Tashkent');
        $currentTime = $now->format('H:i');

        if ($currentTime < self::BACKUP_TIME || $currentTime >= self::BACKUP_WINDOW_END) {
            return [
                'ok' => false,
                'outside_window' => true,
                'message' => 'Baza zaxirasi faqat har kuni soat '.self::BACKUP_TIME.' da (Toshkent) olinadi.',
            ];
        }

        if (SiteSetting::get('last_telegram_backup_date') === $now->toDateString()) {
            return [
                'ok' => true,
                'skipped' => true,
                'message' => 'Bugungi zaxira allaqachon super adminga yuborilgan.',
            ];
        }

        try {
            $meta = $this->createBackup();
        } catch (\Throwable $e) {
            Log::error('Database backup creation failed', [
                'trigger' => $trigger,
                'error' => $e->getMessage(),
            ]);

            $this->recordStatus($now, 'failed', null, 0, $e->getMessage());
            $this->telegram->sendMessage(
                $targetChatId,
                "❌ <b>Baza zaxirasini yaratishda xatolik!</b>\n\n"
                .'⏰ Vaqt: <b>'.$now->format('d.m.Y H:i')."</b>\n"
                .'⚠️ Sabab: <code>'.htmlspecialchars(mb_substr($e->getMessage(), 0, 300)).'</code>'
            );

            return [
                'ok' => false,
                'message' => 'Zaxira yaratishda xatolik: '.$e->getMessage(),
            ];
        }

        if ($meta['compressed_bytes'] > self::TELEGRAM_MAX_BYTES) {
            $sizeText = self::formatBytes($meta['compressed_bytes']);
            $msg = "Zaxira fayli Telegram 50 MB chegarasidan katta ({$sizeText}). Fayl serverda saqlandi: {$meta['filename']}";
            Log::warning('Database backup exceeds Telegram upload limit', $meta);

            $this->recordStatus($now, 'oversized', $meta['filename'], $meta['compressed_bytes'], $msg);
            $this->telegram->sendMessage(
                $targetChatId,
                "⚠️ <b>Baza zaxirasi serverda saqlandi, lekin Telegram chegarasidan katta</b>\n\n"
                .'📁 Fayl: <code>'.htmlspecialchars($meta['filename'])."</code>\n"
                ."📦 Hajm: <b>{$sizeText}</b>\n"
                .'📍 Manzil: <code>storage/app/backups/</code>'
            );

            return [
                'ok' => false,
                'message' => $msg,
                'meta' => $meta,
            ];
        }

        $caption = $this->buildBackupCaption($meta, $trigger);
        $sent = $this->telegram->sendDocument($targetChatId, $meta['path'], $caption, $meta['filename']);

        if ($sent === null) {
            $this->recordStatus($now, 'send_failed', $meta['filename'], $meta['compressed_bytes'], 'Telegram sendDocument failed');

            return [
                'ok' => false,
                'message' => 'Zaxira yaratildi, lekin Telegramga yuborishda xatolik yuz berdi.',
                'meta' => $meta,
            ];
        }

        $this->recordStatus($now, 'ok', $meta['filename'], $meta['compressed_bytes'], null);

        return [
            'ok' => true,
            'message' => "Baza zaxirasi Telegramga yuborildi ({$meta['filename']}, ".self::formatBytes($meta['compressed_bytes']).').',
            'meta' => $meta,
        ];
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1024 * 1024) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / (1024 * 1024), 2).' MB';
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function dumpMysql(PDO $pdo, callable $write): array
    {
        $stmt = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
        $tables = $stmt ? $stmt->fetchAll(PDO::FETCH_NUM) : [];
        $tableCount = 0;
        $totalRows = 0;

        foreach ($tables as $row) {
            $table = (string) ($row[0] ?? '');
            if ($table === '') {
                continue;
            }

            $tableCount++;
            $escapedTable = '`'.str_replace('`', '``', $table).'`';

            $createStmt = $pdo->query("SHOW CREATE TABLE {$escapedTable}");
            $createRow = $createStmt ? $createStmt->fetch(PDO::FETCH_NUM) : null;
            $createSql = (string) ($createRow[1] ?? '');

            $write("-- ------------------------------------------------------------\n");
            $write("-- Table structure for {$escapedTable}\n");
            $write("-- ------------------------------------------------------------\n");
            $write("DROP TABLE IF EXISTS {$escapedTable};\n");
            if ($createSql !== '') {
                $write($createSql.";\n\n");
            }

            if (in_array(strtolower($table), self::SKIP_DATA_TABLES, true)) {
                $write("-- (ephemeral table rows skipped)\n\n");

                continue;
            }

            $totalRows += $this->dumpTableRows($pdo, $table, $escapedTable, $write);
        }

        return [$tableCount, $totalRows];
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function dumpSqlite(PDO $pdo, callable $write): array
    {
        $stmt = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
        $tables = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        $tableCount = 0;
        $totalRows = 0;

        foreach ($tables as $row) {
            $table = (string) ($row['name'] ?? '');
            $createSql = (string) ($row['sql'] ?? '');
            if ($table === '' || $createSql === '') {
                continue;
            }

            $tableCount++;
            $escapedTable = '"'.str_replace('"', '""', $table).'"';

            $write("-- Table: {$table}\n");
            $write("DROP TABLE IF EXISTS {$escapedTable};\n");
            $write($createSql.";\n\n");

            if (in_array(strtolower($table), self::SKIP_DATA_TABLES, true)) {
                continue;
            }

            $totalRows += $this->dumpTableRows($pdo, $table, $escapedTable, $write, '"');
        }

        return [$tableCount, $totalRows];
    }

    private function dumpTableRows(PDO $pdo, string $table, string $escapedTable, callable $write, string $quoteChar = '`'): int
    {
        $select = $pdo->query("SELECT * FROM {$escapedTable}");
        if (! $select) {
            return 0;
        }

        $rowCount = 0;
        $batch = [];
        $columnsSql = null;
        $batchSize = 200;

        while ($record = $select->fetch(PDO::FETCH_ASSOC)) {
            if ($columnsSql === null) {
                $cols = array_map(
                    static fn (string $c): string => $quoteChar.str_replace($quoteChar, $quoteChar.$quoteChar, $c).$quoteChar,
                    array_keys($record)
                );
                $columnsSql = implode(', ', $cols);
            }

            $values = [];
            foreach ($record as $val) {
                if ($val === null) {
                    $values[] = 'NULL';
                } elseif (is_bool($val)) {
                    $values[] = $val ? '1' : '0';
                } elseif (is_int($val) || is_float($val)) {
                    $values[] = (string) $val;
                } else {
                    $quoted = $pdo->quote((string) $val);
                    $values[] = $quoted !== false ? $quoted : "'".addslashes((string) $val)."'";
                }
            }

            $batch[] = '('.implode(', ', $values).')';
            $rowCount++;

            if (count($batch) >= $batchSize) {
                $write("INSERT INTO {$escapedTable} ({$columnsSql}) VALUES\n".implode(",\n", $batch).";\n");
                $batch = [];
            }
        }

        if ($batch !== [] && $columnsSql !== null) {
            $write("INSERT INTO {$escapedTable} ({$columnsSql}) VALUES\n".implode(",\n", $batch).";\n");
        }

        if ($rowCount > 0) {
            $write("\n");
        }

        return $rowCount;
    }

    private function pruneOldLocalBackups(string $backupDir): void
    {
        $files = glob($backupDir.DIRECTORY_SEPARATOR.'81-maktab_*.sql.gz') ?: [];
        if (count($files) <= self::MAX_LOCAL_BACKUPS) {
            return;
        }

        usort($files, static fn (string $a, string $b): int => (@filemtime($b) ?: 0) <=> (@filemtime($a) ?: 0));

        foreach (array_slice($files, self::MAX_LOCAL_BACKUPS) as $oldFile) {
            @unlink($oldFile);
        }
    }

    private function buildBackupCaption(array $meta, string $trigger): string
    {
        $triggerLabel = match ($trigger) {
            'scheduled', 'cron' => '⏰ Kunlik avtomatik ('.self::BACKUP_TIME.')',
            default => '💾 Avtomatik zaxira ('.self::BACKUP_TIME.')',
        };

        $summaryLine = '';
        try {
            $users = User::count();
            $teachers = Teacher::count();
            $posts = Post::count();
            $courses = Course::count();
            $exams = Exam::count();
            $donors = User::query()->activeDonors()->count();
            $summaryLine = "\n📊 <b>Sayt holati:</b>\n"
                ."👥 Foydalanuvchilar: <b>{$users}</b> (⭐ Donorlar: <b>{$donors}</b>)\n"
                ."👨‍🏫 Ustozlar: <b>{$teachers}</b> | 📰 Yangiliklar: <b>{$posts}</b>\n"
                ."📚 Kurslar: <b>{$courses}</b> | 📝 Imtihonlar: <b>{$exams}</b>";
        } catch (\Throwable) {
            $summaryLine = '';
        }

        $compressed = self::formatBytes((int) $meta['compressed_bytes']);
        $raw = self::formatBytes((int) $meta['raw_bytes']);
        $seconds = round(((int) $meta['duration_ms']) / 1000, 2);

        return "💾 <b>81-IDUM — Baza zaxirasi</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            ."📌 Manba: {$triggerLabel}\n"
            .'🕒 Vaqt: <b>'.htmlspecialchars((string) $meta['created_at'])."</b> (Toshkent)\n"
            .'🗄 Baza: <code>'.htmlspecialchars((string) $meta['database'])."</code>\n"
            ."📋 Jadvallar: <b>{$meta['tables']}</b> | Qatorlar: <b>".number_format((int) $meta['rows'], 0, '.', ' ')."</b>\n"
            ."📦 Hajm: <b>{$compressed}</b> (ochiq: {$raw}) • {$seconds}s"
            .$summaryLine;
    }

    private function recordStatus(\Illuminate\Support\Carbon $now, string $status, ?string $filename, int $bytes, ?string $error): void
    {
        try {
            SiteSetting::set('last_telegram_backup_at', $now->format('d.m.Y H:i:s'));
            SiteSetting::set('last_telegram_backup_status', $status);
            if ($status === 'ok') {
                SiteSetting::set('last_telegram_backup_date', $now->toDateString());
            }
            if ($filename !== null) {
                SiteSetting::set('last_telegram_backup_file', $filename);
                SiteSetting::set('last_telegram_backup_size', self::formatBytes($bytes));
            }
            SiteSetting::set('last_telegram_backup_error', $error);
        } catch (\Throwable) {
            // ignore SiteSetting write failure during DB issues
        }
    }
}
