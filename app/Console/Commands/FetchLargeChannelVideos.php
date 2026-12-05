<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\TelegramChannelPost;
use App\Services\TelegramChannel\ChannelMediaImporter;
use App\Services\TelegramChannel\ChannelSettings;
use App\Services\TelegramChannel\LargeVideoDownloader;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Kanaldan kelgan 20 MB+ videolarni saytga yuklaydi.
 * Yuklanguncha post Telegram pleyerida ko'rinadi; yuklangach o'z videosiga o'tadi.
 * Elite Host jadvali: har 5 daqiqada `php artisan telegram:fetch-large-videos`.
 */
class FetchLargeChannelVideos extends Command
{
    protected $signature = 'telegram:fetch-large-videos {--limit=3 : Bir ishga tushishda nechta video}';

    protected $description = 'Telegram kanalidagi 20 MB dan katta videolarni MTProto orqali saytga yuklaydi';

    public function handle(LargeVideoDownloader $downloader, ChannelSettings $settings, ChannelMediaImporter $media): int
    {
        $username = $settings->username();
        if (! $downloader->configured() || ! $username) {
            $this->warn('TELEGRAM_API_ID / TELEGRAM_API_HASH sozlanmagan yoki kanal ochiq emas — o‘tkazib yuborildi.');

            return self::SUCCESS;
        }

        // Jarayon 900 s dan oshmaydi — bundan eski qulf qulagan jarayondan qolgan bo'ladi.
        $lock = Cache::lock('telegram:large-videos', 960);
        if (! $lock->get()) {
            $this->info('Oldingi yuklash hali tugamagan.');

            return self::SUCCESS;
        }

        try {
            $prefix = "https://t.me/{$username}/";
            $posts = Post::query()
                ->whereNull('video_path')
                ->where('video_url', 'like', $prefix.'%')
                ->whereIn('id', TelegramChannelPost::query()->whereNotNull('post_id')->select('post_id'))
                ->oldest('id')
                ->get()
                // 3 marta yuklanmagan video (masalan, kanaldan o'chirilgan) boshqalarni to'smasin.
                ->reject(fn (Post $post) => (int) Cache::get("large-video-fails:{$post->id}", 0) >= 3)
                ->take(max(1, (int) $this->option('limit')));

            foreach ($posts as $post) {
                $messageId = (int) substr((string) $post->video_url, strlen($prefix));
                $tmp = storage_path('app/large-video-'.$post->id.'.part');

                try {
                    $downloader->download($username, $messageId, $tmp);
                    $path = $media->saveVideoFile($tmp, mime_content_type($tmp) ?: 'video/mp4');
                    if ($path === null) {
                        throw new \RuntimeException('Videoni saqlab bo‘lmadi.');
                    }

                    $post->forceFill(['video_path' => $path, 'video_url' => null, 'post_kind' => 'video_news'])->save();
                    TelegramChannelPost::query()->where('post_id', $post->id)->where('error', 'like', '%20 MB%')->update(['error' => null]);
                    $this->info("#{$post->id}: video yuklandi ({$path}).");
                } catch (\Throwable $e) {
                    if (is_file($tmp)) { // MadelineProto @ ni ham istisnoga aylantiradi
                        unlink($tmp);
                    }
                    Cache::put("large-video-fails:{$post->id}", (int) Cache::get("large-video-fails:{$post->id}", 0) + 1, now()->addDays(7));
                    Log::warning('telegram_channel.large_video_failed', ['post_id' => $post->id, 'error' => $e->getMessage()]);
                    $this->error("#{$post->id}: ".$e->getMessage());
                }
            }
        } finally {
            $downloader->shutdown();
            $lock->release();
        }

        return self::SUCCESS;
    }
}
