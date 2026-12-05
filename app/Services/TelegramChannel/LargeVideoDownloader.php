<?php

namespace App\Services\TelegramChannel;

use danog\MadelineProto\API;
use danog\MadelineProto\Logger;
use danog\MadelineProto\Settings;
use danog\MadelineProto\Settings\AppInfo;

/**
 * 20 MB dan katta kanal videolarini MTProto (MadelineProto) orqali bot tokeni bilan yuklab oladi — 2 GB gacha.
 * Faqat CLI'da ishlatiladi (telegram:fetch-large-videos), chunki veb-so'rov vaqti cheklangan.
 */
class LargeVideoDownloader
{
    public function configured(): bool
    {
        return (int) config('telegram.api_id') > 0
            && trim((string) config('telegram.api_hash')) !== ''
            && trim((string) config('telegram.bot_token')) !== ''
            && class_exists(API::class);
    }

    /** Postdagi videoni $absolutePath ga yozadi; muvaffaqiyatsiz bo'lsa istisno tashlaydi. */
    public function download(string $channelUsername, int $messageId, string $absolutePath): void
    {
        $result = $this->api()->channels->getMessages(
            channel: '@'.ltrim($channelUsername, '@'),
            id: [['_' => 'inputMessageID', 'id' => $messageId]],
        );

        $message = $result['messages'][0] ?? null;
        if (! is_array($message) || empty($message['media'])) {
            throw new \RuntimeException("Xabar #{$messageId} da media topilmadi.");
        }

        $this->api()->downloadToFile($message, $absolutePath);
    }

    /** MadelineProto orqa fonda IPC jarayon ochadi — har ishga tushishdan keyin yopamiz, hostingda qolib ketmasin. */
    public function shutdown(): void
    {
        if ($this->api) {
            try {
                $this->api->restart(); // event handler'siz IPC jarayonini tugatadi (keyingi ulanishda o'zi ochiladi)
            } catch (\Throwable) {
                // allaqachon to'xtagan
            }
            $this->api = null;
        }
    }

    private ?API $api = null;

    private function api(): API
    {
        if ($this->api) {
            return $this->api;
        }

        $dir = storage_path('app/madeline');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $settings = (new Settings())->setAppInfo(
            (new AppInfo())->setApiId((int) config('telegram.api_id'))->setApiHash((string) config('telegram.api_hash'))
        );
        $settings->getLogger()->setLevel(Logger::LEVEL_ERROR)->setType(Logger::FILE_LOGGER)->setExtra(storage_path('logs/madeline.log'));

        $this->api = new API($dir.'/bot.madeline', $settings);
        if ($this->api->getAuthorization() !== API::LOGGED_IN) {
            $this->api->botLogin((string) config('telegram.bot_token'));
        }

        return $this->api;
    }
}
