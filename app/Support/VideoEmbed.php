<?php

namespace App\Support;

final class VideoEmbed
{
    /**
     * Parse various video URLs into embeddable versions.
     *
     * @return array{type: string, src: string, id: string|null}|null
     */
    public static function parse(?string $url): ?array
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $url = trim($url);

        // 1. YouTube
        if (preg_match('~(?:youtube\.com/(?:embed/|watch\?v=|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{6,12})~', $url, $m)) {
            $id = $m[1];

            return [
                'type' => 'youtube',
                'src' => "https://www.youtube.com/embed/{$id}?rel=0",
                'id' => $id,
            ];
        }

        // 2. Instagram (Reels, Posts, TV)
        // Pattern: instagram.com/reels/XXXX/ or instagram.com/p/XXXX/ or instagram.com/reel/XXXX/
        if (preg_match('~instagram\.com/(p|reel|reels|tv)/([a-zA-Z0-9_-]+)~', $url, $m)) {
            $path = $m[1] === 'reels' ? 'reel' : $m[1];
            $id = $m[2];

            return [
                'type' => 'instagram',
                'src' => "https://www.instagram.com/{$path}/{$id}/embed",
                'id' => $id,
            ];
        }

        // 3. TikTok
        // Pattern: tiktok.com/@user/video/XXXX or vm.tiktok.com/XXXX
        if (preg_match('~tiktok\.com/.*video/(\d+)~', $url, $m)) {
            $id = $m[1];

            return [
                'type' => 'tiktok',
                'src' => "https://www.tiktok.com/embed/v2/{$id}",
                'id' => $id,
            ];
        }

        return null;
    }

    /**
     * Ommaviy Telegram kanal posti (https://t.me/kanal/123) ni embed manziliga aylantirish.
     * Yopiq kanal (t.me/c/...) postlarini joylab bo'lmaydi — null qaytadi.
     *
     * @return array{type: string, src: string, id: string|null}|null
     */
    public static function parseTelegram(?string $url): ?array
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        if (! preg_match('~^(?:https?://)?(?:www\.)?(?:t\.me|telegram\.me)/(?:s/)?([A-Za-z][A-Za-z0-9_]{3,31})/(\d{1,10})(?:[/?#].*)?$~', trim($url), $m)) {
            return null;
        }

        $post = $m[1].'/'.$m[2];

        return [
            'type' => 'telegram',
            'src' => "https://t.me/{$post}?embed=1&mode=tme",
            'id' => $post,
        ];
    }
}
