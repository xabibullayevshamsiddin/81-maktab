<?php

namespace App\Services;

use App\Models\Exam;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Admin paneldan bazani yangilash (php artisan migrate --force).
 * Shared hostingda (Elite Host) terminal bo'lmagani uchun yangi kod yuklangach migratsiyalar shu yerdan ishga tushiriladi.
 */
class DatabaseMigrationService
{
    private ?Migrator $migrator = null;

    /**
     * Migrator konteynerda "migrator" nomi bilan (kechiktirilgan provayder) ro'yxatdan o'tgan.
     */
    private function migrator(): Migrator
    {
        return $this->migrator ??= app('migrator');
    }

    /**
     * Hali ishga tushmagan migratsiyalar nomlari.
     *
     * @return list<string>
     */
    public function pending(): array
    {
        try {
            $files = $this->migrator()->getMigrationFiles($this->paths());
            $repository = $this->migrator()->getRepository();
            $ran = $repository->repositoryExists() ? $repository->getRan() : [];

            return array_values(array_diff(array_keys($files), $ran));
        } catch (\Throwable $e) {
            Log::warning('admin.migrate.pending_failed', ['message' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * @return array{ok: bool, ran: list<string>, output: string}
     */
    public function run(): array
    {
        $lock = Cache::lock('admin-database-migrate', 600);
        if (! $lock->get()) {
            return ['ok' => false, 'ran' => [], 'output' => 'Migratsiya allaqachon ishlayapti. Birozdan so‘ng sahifani yangilang.'];
        }

        $before = $this->pending();

        try {
            if (function_exists('set_time_limit') && (int) ini_get('max_execution_time') !== 0) {
                @set_time_limit(300);
            }

            $exitCode = Artisan::call('migrate', ['--force' => true]);
            $output = trim(Artisan::output());

            // Konfiguratsiya/marshrut/ko'rinish keshlari yangi kodga mos bo'lishi uchun.
            try {
                Artisan::call('optimize:clear');
            } catch (\Throwable) {
                // Kesh tozalanmasa ham migratsiya natijasi muhimroq.
            }

            Exam::forgetVariantSchemaState();
            $ran = array_values(array_diff($before, $this->pending()));

            Log::info('admin.migrate.finished', ['exit_code' => $exitCode, 'ran' => $ran]);

            return ['ok' => $exitCode === 0, 'ran' => $ran, 'output' => $output];
        } catch (\Throwable $e) {
            Log::error('admin.migrate.failed', ['message' => $e->getMessage()]);

            return ['ok' => false, 'ran' => array_values(array_diff($before, $this->pending())), 'output' => $e->getMessage()];
        } finally {
            $lock->release();
        }
    }

    /**
     * @return list<string>
     */
    private function paths(): array
    {
        return array_merge([database_path('migrations')], $this->migrator()->paths());
    }
}
