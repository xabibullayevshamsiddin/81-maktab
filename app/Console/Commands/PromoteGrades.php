<?php

namespace App\Console\Commands;

use App\Services\SchoolClassLifecycleService;
use Illuminate\Console\Command;
use LogicException;

class PromoteGrades extends Command
{
    protected $signature = 'grades:promote
        {--from-year= : Joriy o\'quv yilining boshlanish yili}
        {--to-year= : Keyingi o\'quv yilining boshlanish yili}
        {--dry-run : Hech narsani o\'zgartirmaydi, faqat ko\'rsatadi}
        {--force : Shu o\'quv yili promotionini qayta ishga tushirishga ruxsat beradi}
        {--auto : Avtomatik rejim: faqat 1-sentabr kuni va shu yil uchun hali bajarilmagan bo\'lsa ishlaydi}';

    protected $description = 'O\'quvchilarni keyingi sinfga o\'tkazadi, 11-sinflarni ota-ona rejimiga chiqaradi.';

    public function __construct(
        private readonly SchoolClassLifecycleService $schoolClassLifecycleService,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        if ($this->option('auto')) {
            try {
                $summary = $this->schoolClassLifecycleService->runAutomaticPromotionIfDue();
            } catch (LogicException $exception) {
                $this->error($exception->getMessage());

                return self::FAILURE;
            }

            if ($summary === null) {
                $this->info("Bugun avtomatik ko'tarish kuni emas yoki u allaqachon bajarilgan — hech narsa qilinmadi.");

                return self::SUCCESS;
            }

            $this->info("Avtomatik ko'tarish bajarildi: {$summary['promoted_students']} ta o'quvchi ko'tarildi, {$summary['graduated_students']} ta bitiruvchi.");

            return self::SUCCESS;
        }
        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $fromYear = (int) ($this->option('from-year') ?: now()->year);
        $toYear = (int) ($this->option('to-year') ?: ($fromYear + 1));

        if ($dryRun) {
            $this->info('[DRY RUN] Hech narsa o\'zgartirilmaydi.');
        }

        try {
            $summary = $this->schoolClassLifecycleService->promoteAcademicYear(
                fromYear: $fromYear,
                toYear: $toYear,
                dryRun: $dryRun,
                force: $force,
            );
        } catch (LogicException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info("{$fromYear}-{$toYear} o'quv yili promotion natijasi:");
        $this->line("Ko'tarilgan sinflar: {$summary['promoted_classes']}");
        $this->line("Bitiruvchi sinflar:  {$summary['graduated_classes']}");
        $this->line("Yangi 1-sinf:        {$summary['new_first_grade_classes']}");
        $this->line("Ko'tarilgan o'quvchilar: {$summary['promoted_students']}");
        $this->line("Bitiruvchi o'quvchilar:  {$summary['graduated_students']}");
        $this->line("Majburiy sinf tanlashga: {$summary['selection_required']}");
        $this->line("O'tkazib yuborildi:      {$summary['skipped']}");

        if ($dryRun) {
            $this->warn('Bu DRY RUN edi — hech narsa saqlanmadi.');
        }

        return self::SUCCESS;
    }
}
