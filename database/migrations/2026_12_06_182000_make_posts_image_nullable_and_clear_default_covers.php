<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('posts') || ! Schema::hasColumn('posts', 'image')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE `posts` MODIFY `image` VARCHAR(255) NULL DEFAULT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE posts ALTER COLUMN image DROP NOT NULL');
        }

        // Telegram kanaldan rasmsiz kelib, avval avtomatik logo (og-image.jpg) muqova qo'yilgan
        // eski postlarni toza matnli (image = null) holatga keltiramiz.
        if (! Schema::hasTable('telegram_channel_posts')) {
            return;
        }

        $records = DB::table('telegram_channel_posts')
            ->whereNotNull('post_id')
            ->get(['id', 'post_id', 'message']);

        foreach ($records as $record) {
            $msg = is_string($record->message) ? json_decode($record->message, true) : null;
            if (! is_array($msg)) {
                continue;
            }

            $hasPhoto = ! empty($msg['photo']) && is_array($msg['photo']);
            $hasVideoThumb = ! empty($msg['video']['thumbnail']['file_id'])
                || ! empty($msg['video']['thumb']['file_id']);
            $hasImageDoc = ! empty($msg['document']['file_id'])
                && str_starts_with((string) ($msg['document']['mime_type'] ?? ''), 'image/');

            if ($hasPhoto || $hasVideoThumb || $hasImageDoc) {
                continue;
            }

            $post = DB::table('posts')->where('id', $record->post_id)->first(['id', 'image', 'gallery']);
            if (! $post || empty($post->image)) {
                continue;
            }

            // Agar keyinchalik admin qo'lda galereya rasm qo'shgan bo'lsa tegmaymiz
            $gallery = is_string($post->gallery) ? json_decode($post->gallery, true) : [];
            if (is_array($gallery) && count($gallery) > 0) {
                continue;
            }

            $oldImage = (string) $post->image;
            DB::table('posts')->where('id', $post->id)->update(['image' => null]);

            try {
                if ($oldImage !== '' && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            } catch (\Throwable) {
                // Best-effort cleanup
            }
        }
    }

    public function down(): void
    {
        // Column nullability rollback skipped intentionally so existing text-only posts are preserved.
    }
};
