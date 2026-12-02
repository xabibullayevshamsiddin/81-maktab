<?php

namespace App\Console\Commands;

use App\Services\DavraGamesService;
use Illuminate\Console\Command;

class SyncDavraGamesCommand extends Command
{
    protected $signature = 'davra:sync-games {--max-pages=20 : Maksimal sahifalar soni}';

    protected $description = 'Davra Books API orqali ochiq ta’limiy o‘yinlarni mahalliy davra_games jadvaliga sinxronlash';

    public function handle(DavraGamesService $games): int
    {
        $maxPages = max(1, min(100, (int) $this->option('max-pages')));
        $result = $games->syncAll($maxPages);

        if (!$result['ok']) {
            $this->error('Sinxronlash muvaffaqiyatsiz: ' . ($result['error'] ?: 'Noma’lum xato'));

            return self::FAILURE;
        }

        $this->info("Davra Books o‘yinlari sinxronlandi: {$result['synced']} ta saqlandi, {$result['deleted']} ta eskirgan o‘chirildi ({$result['pages']} sahifa).");

        return self::SUCCESS;
    }
}
