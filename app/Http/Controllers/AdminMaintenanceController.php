<?php

namespace App\Http\Controllers;

use App\Services\DatabaseBackupService;
use App\Services\DatabaseMigrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Admin panel → Sozlamalar: bazani bir tugma bilan yangilash (faqat super admin).
 */
class AdminMaintenanceController extends Controller
{
    public function migrate(Request $request, DatabaseMigrationService $migrations, DatabaseBackupService $backups): RedirectResponse
    {
        $pending = $migrations->pending();
        if ($pending === []) {
            return redirect()->route('admin.settings.index')->with('success', 'Baza yangi — ishga tushirilmagan migratsiya yo‘q.');
        }

        $notes = [];
        if ($request->boolean('backup_first')) {
            try {
                $backup = $backups->sendBackupToTelegram(null, 'before_migrate');
                $notes[] = $backup['ok'] ? 'Zaxira Telegramga yuborildi.' : 'Zaxira yuborilmadi: '.$backup['message'];
            } catch (\Throwable $e) {
                $notes[] = 'Zaxira yuborilmadi: '.$e->getMessage();
            }
        }

        Log::notice('admin.migrate.requested', ['user_id' => (int) $request->user()->id, 'pending' => $pending]);

        $result = $migrations->run();
        $summary = $result['ok']
            ? 'Baza yangilandi: '.count($result['ran']).' ta migratsiya bajarildi.'
            : 'Migratsiyada xatolik bo‘ldi. Natijani pastda ko‘ring.';

        return redirect()
            ->route('admin.settings.index')
            ->with($result['ok'] ? 'success' : 'error', trim($summary.' '.implode(' ', $notes)))
            ->with('migrate_result', $result);
    }
}
