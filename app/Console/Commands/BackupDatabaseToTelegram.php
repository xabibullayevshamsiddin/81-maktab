<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class BackupDatabaseToTelegram extends Command
{
    protected $signature = 'db:backup-telegram
        {--chat-id= : Ixtiyoriy Telegram chat ID (bo\'sh bo\'lsa TELEGRAM_ADMIN_CHAT_ID ishlatiladi)}
        {--trigger=scheduled : Zaxira manbasi (scheduled, telegram, admin_panel, cron)}';

    protected $description = 'Ma\'lumotlar bazasini siqilgan .sql.gz zaxiraga olib, admin Telegramiga yuborish';

    public function handle(DatabaseBackupService $backupService): int
    {
        $chatIdOpt = $this->option('chat-id');
        $chatId = ($chatIdOpt !== null && $chatIdOpt !== '') ? (int) $chatIdOpt : null;
        $trigger = (string) ($this->option('trigger') ?: 'scheduled');

        $result = $backupService->sendBackupToTelegram($chatId, $trigger);

        if ($result['ok']) {
            $this->info($result['message']);

            return self::SUCCESS;
        }

        $this->error($result['message']);

        return self::FAILURE;
    }
}
