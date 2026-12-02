<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('grades:promote')->yearlyOn(9, 1, '06:00');

        // Telegram verifikatsiya eskirgan yozuvlarini tozalash
        $schedule->command('telegram:clean-expired')->hourly();

        // Muddati tugagan bloklangan foydalanuvchilarni avtomatik ochish — har 5 daqiqada
        $schedule->command('users:unblock-expired')->everyFiveMinutes();

        // Muddati tugagan donorlarni oddiy foydalanuvchiga tushirish — har daqiqada
        $schedule->command('donations:expire')->everyMinute();

        // Donor muddati tugashidan oldin ogohlantirish — kuniga 1 marta (ertalab 9:00)
        $schedule->command('donors:warn-expiring')->dailyAt('09:00');

        // Kunlik baza zaxirasini soat 04:00 da (Toshkent vaqti) admin Telegramiga yuborish
        $backupTime = (string) config('telegram.backup_time', '04:00');
        if (! preg_match('/^\d{2}:\d{2}$/', $backupTime)) {
            $backupTime = '04:00';
        }
        $schedule->command('db:backup-telegram --trigger=scheduled')
            ->dailyAt($backupTime)
            ->timezone('Asia/Tashkent')
            ->withoutOverlapping();

        // Kunlik statistika hisoboti — har kuni ertalab 8:00
        $schedule->command('stats:send-report --period=daily')->dailyAt('08:00')->timezone('Asia/Tashkent');

        // Haftalik statistika hisoboti — har dushanba ertalab 8:00
        $schedule->command('stats:send-report --period=weekly')->weeklyOn(1, '08:00')->timezone('Asia/Tashkent');

        // Telegram getUpdates polling — webhook faol bo'lsa ishlamaydi
        // Agar webhook o'chirilgan bo'lsa, quyidagini yoqing:
        // if (app()->environment('local')) {
        //     $schedule->command('telegram:poll --once')->everyMinute()->withoutOverlapping();
        // }

        // Kurs boshlanishi haqida eslatma — kuniga 1 marta (ertalab 8:00)
        $schedule->command('telegram:course-reminders')->dailyAt('08:00');

        if (config('backup.schedule_enabled')) {
            $schedule->command('backup:clean')->daily()->at('01:00');
            $schedule->command('backup:run')->daily()->at('01:30');
        }

        // Davra Books ta'limiy o'yinlar zaxira sinxronizatsiyasi (webhook bilan birga har soatda)
        if (filled(config('davra_games.api_key'))) {
            $schedule->command('davra:sync-games')->hourly()->withoutOverlapping();
        }
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
