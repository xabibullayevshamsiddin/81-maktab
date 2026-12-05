<?php

namespace App\Services\TelegramChannel;

use App\Services\ImageService;
use App\Services\TelegramService;
use App\Helpers\StorageHelper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Telegram xabaridagi rasm/videoni saytga yuklaydi.
 *
 * Cheklovlar (Bot API): bot faqat 20 MB gacha faylni yuklab ola oladi.
 * Kattaroq videolar uchun saytda Telegramning o'z pleyeri (embed) ishlatiladi — faqat ochiq kanalda.
 */
class ChannelMediaImporter
{
    public function __construct(
        private readonly TelegramService $telegram,
        private readonly ImageService $images,
    ) {
    }

    /**
     * Xabardagi media turini aniqlash.
     *
     * @return array{type: string, file_id: string, size: int, mime: ?string, thumb_id: ?string}|null
     */
    public function describe(array $message): ?array
    {
        if (! empty($message['photo']) && is_array($message['photo'])) {
            // Telegram bir rasmning bir necha o'lchamini beradi — eng kattasini olamiz.
            $largest = collect($message['photo'])->sortByDesc(fn ($p) => ($p['width'] ?? 0) * ($p['height'] ?? 0))->first();

            return ['type' => 'photo', 'file_id' => (string) $largest['file_id'], 'size' => (int) ($largest['file_size'] ?? 0), 'mime' => 'image/jpeg', 'thumb_id' => null];
        }

        foreach (['video', 'animation'] as $key) {
            if (! empty($message[$key]['file_id'])) {
                $video = $message[$key];

                return [
                    'type' => 'video',
                    'file_id' => (string) $video['file_id'],
                    'size' => (int) ($video['file_size'] ?? 0),
                    'mime' => $video['mime_type'] ?? 'video/mp4',
                    'thumb_id' => $video['thumbnail']['file_id'] ?? $video['thumb']['file_id'] ?? null,
                ];
            }
        }

        // Rasm "fayl" sifatida yuborilgan bo'lsa (siqilmagan sifat).
        if (! empty($message['document']['file_id']) && str_starts_with((string) ($message['document']['mime_type'] ?? ''), 'image/')) {
            $doc = $message['document'];

            return ['type' => 'photo', 'file_id' => (string) $doc['file_id'], 'size' => (int) ($doc['file_size'] ?? 0), 'mime' => $doc['mime_type'], 'thumb_id' => null];
        }

        return null;
    }

    /** Rasmni yuklab, sayt kartochkasi o'lchamiga keltirib saqlaydi. Muvaffaqiyatsiz bo'lsa null. */
    public function storeImage(string $fileId, string $directory = 'posts'): ?string
    {
        $tmp = $this->telegram->downloadFile($fileId);
        if ($tmp === null) {
            return null;
        }

        try {
            StorageHelper::ensureStoragePath($directory);
            $file = new UploadedFile($tmp, 'telegram.jpg', null, null, true);

            return $this->images->storeStandardCardImage($file, $directory);
        } catch (\Throwable $e) {
            Log::warning('telegram_channel.image_failed', ['error' => $e->getMessage()]);

            return null;
        } finally {
            @unlink($tmp);
        }
    }

    /** Videoni (20 MB gacha) o'zgartirmasdan saqlaydi. */
    public function storeVideo(string $fileId, ?string $mime, int $knownSize = 0): ?string
    {
        if ($knownSize > TelegramService::MAX_DOWNLOAD_BYTES) {
            return null;
        }

        $tmp = $this->telegram->downloadFile($fileId);

        return $tmp === null ? null : $this->saveVideoFile($tmp, $mime);
    }

    /** Vaqtinchalik video faylni posts/videos ga ko'chiradi (fayl har holda o'chiriladi). */
    public function saveVideoFile(string $tmp, ?string $mime): ?string
    {
        try {
            $extension = match (true) {
                str_contains((string) $mime, 'webm') => 'webm',
                str_contains((string) $mime, 'quicktime') => 'mov',
                default => 'mp4',
            };
            $path = 'posts/videos/'.Str::uuid().'.'.$extension;
            StorageHelper::ensureStoragePath('posts/videos');

            $stream = fopen($tmp, 'rb');
            Storage::disk('public')->put($path, $stream);
            if (is_resource($stream)) {
                fclose($stream);
            }

            return Storage::disk('public')->exists($path) ? $path : null;
        } catch (\Throwable $e) {
            Log::warning('telegram_channel.video_failed', ['error' => $e->getMessage()]);

            return null;
        } finally {
            @unlink($tmp);
        }
    }

    /** Matnli postlar uchun standart muqova (maktab emblemasi) — har bir post uchun alohida nusxa. */
    public function storeDefaultCover(): ?string
    {
        $source = public_path('temp/img/og-image.jpg');
        if (! is_file($source)) {
            return null;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'tgc_');
        if ($tmp === false || ! copy($source, $tmp)) {
            return null;
        }

        try {
            StorageHelper::ensureStoragePath('posts');

            return $this->images->storeStandardCardImage(new UploadedFile($tmp, 'cover.jpg', 'image/jpeg', null, true), 'posts');
        } catch (\Throwable $e) {
            Log::warning('telegram_channel.cover_failed', ['error' => $e->getMessage()]);

            return null;
        } finally {
            @unlink($tmp);
        }
    }
}
