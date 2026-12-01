<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Post;
use App\Models\Teacher;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class StandardizeSiteImages extends Command
{
    protected $signature = 'images:standardize';

    protected $description = "Mavjud yangilik, kurs va ustoz rasmlarini yagona 4:3 (1200x900) standart o'lchamga keltirish";

    public function handle(ImageService $imageService): int
    {
        $converted = 0;
        $skipped = 0;

        $targets = [
            ['label' => 'posts', 'query' => Post::query()->whereNotNull('image'), 'dir' => 'posts', 'portrait' => false],
            ['label' => 'courses', 'query' => Course::query()->whereNotNull('image'), 'dir' => 'courses', 'portrait' => false],
            ['label' => 'teachers', 'query' => Teacher::query()->whereNotNull('image'), 'dir' => 'teachers', 'portrait' => true],
        ];

        foreach ($targets as $target) {
            foreach ($target['query']->cursor() as $model) {
                $oldPath = trim((string) $model->image);
                if ($oldPath === '') {
                    continue;
                }

                try {
                    $newPath = $imageService->normalizeStoredImage(
                        $oldPath,
                        $target['dir'],
                        ImageService::STANDARD_WIDTH,
                        ImageService::STANDARD_HEIGHT,
                        $target['portrait']
                    );

                    if ($newPath === null) {
                        $skipped++;
                        continue;
                    }

                    $model->image = $newPath;
                    $model->saveQuietly();

                    if ($oldPath !== $newPath) {
                        Storage::disk('public')->delete($oldPath);
                    }

                    $converted++;
                    $this->line("[{$target['label']}] #{$model->id}: {$oldPath} -> {$newPath}");
                } catch (\Throwable $e) {
                    $this->warn("[{$target['label']}] #{$model->id} xato: {$e->getMessage()}");
                }
            }
        }

        $this->info("Yakunlandi: {$converted} ta rasm 4:3 (1200x900) formatga o'tkazildi, {$skipped} ta rasm allaqachon standart yoki topilmadi.");

        return self::SUCCESS;
    }
}
