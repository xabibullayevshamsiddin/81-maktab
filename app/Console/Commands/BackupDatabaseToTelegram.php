<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class BackupDatabaseToTelegram extends Command
{
    protected $signature = 'db:backup-telegram
        {--trigger=scheduled : Faqat avtomatik triggerlar ruxsat etiladi (scheduled, cron)}';

    protected $description = 'Kunlik 04:00 baza zaxirasini siqilgan .sql.gz qilib faqat super admin Telegramiga yuborish';

    public function handle(DatabaseBackupService $backupService): int
    {
        $trigger = (string) ($this->option('trigger') ?: 'scheduled');

        $result = $backupService->sendBackupToTelegram(null, $trigger);

        if ($result['ok']) {
            $this->info($result['message']);

            return self::SUCCESS;
        }

        $this->error($result['message']);

        return self::FAILURE;
    }
}
