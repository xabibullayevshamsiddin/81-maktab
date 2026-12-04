<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    private string $token;
    private string $baseUrl;

    public function __construct()
    {
        $this->token = (string) config('telegram.bot_token', '');
        $this->baseUrl = (string) config('telegram.api_base', 'https://api.telegram.org');
    }

    public static function defaultCommands(): array
    {
        return [
            ['command' => 'start', 'description' => 'Tasdiqlashni boshlash'],
            ['command' => 'help', 'description' => 'Yordam va buyruqlar'],
            ['command' => 'natijalarim', 'description' => 'Imtihon natijalarim'],
            ['command' => 'profil', 'description' => 'Profil ma\'lumotlarim'],
            ['command' => 'bolam', 'description' => "Farzandim haqida ma'lumot"],
        ];
    }

    /**
     | Super admin Telegram Chat ID sini olish (.env TELEGRAM_ADMIN_CHAT_ID birinchi, bo'sh bo'lsa SiteSetting).
     | Xatolik ogohlantirishlari va baza zaxirasi FAQAT shu chatga yuboriladi.
     */
    public function resolveAdminChatId(): ?int
    {
        $raw = trim((string) config('telegram.admin_chat_id', ''));

        if ($raw === '') {
            try {
                $raw = trim((string) (SiteSetting::get('telegram_admin_chat_id', '') ?? ''));
            } catch (\Throwable) {
                $raw = '';
            }
        }

        if ($raw === '' || ! preg_match('/^-?\d+$/', $raw)) {
            return null;
        }

        $chatId = (int) $raw;

        return $chatId !== 0 ? $chatId : null;
    }

    /**
     | Xatolik ogohlantirishlari va baza zaxirasi yuborilishi ruxsat etilganmi (faqat production).
     */
    public function adminNotificationsEnabled(): bool
    {
        return (bool) config('telegram.admin_notifications_enabled', false);
    }

    /**
     | Berilgan Telegram chat SUPER ADMIN ekanligini tekshirish
     | (sozlangan TELEGRAM_ADMIN_CHAT_ID yoki Telegrami ulangan super_admin rolidagi foydalanuvchi).
     | Oddiy adminlar admin buyruqlaridan foydalana olmaydi.
     */
    public function isAdminChat(int $chatId): bool
    {
        if ($chatId === 0) {
            return false;
        }

        $configuredAdminId = $this->resolveAdminChatId();
        if ($configuredAdminId !== null && $chatId === $configuredAdminId) {
            return true;
        }

        try {
            $user = User::query()
                ->where('telegram_chat_id', $chatId)
                ->with('roleRelation')
                ->first();

            return $user !== null && $user->isSuperAdmin();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     | Asosiy admin chatiga xabar yuborish.
     */
    public function sendAdminMessage(string $text, ?array $replyMarkup = null): ?array
    {
        $chatId = $this->resolveAdminChatId();
        if ($chatId === null) {
            return null;
        }

        return $this->sendMessage($chatId, $text, $replyMarkup);
    }

    /**
     | Fayl (hujjat) yuborish — baza zaxirasi (.sql.gz) va hisobotlar uchun.
     */
    public function sendDocument(int $chatId, string $filePath, string $caption = '', ?string $fileName = null): ?array
    {
        if ($this->token === '') {
            Log::error('Telegram Bot Token is not configured.');

            return null;
        }

        if (! is_file($filePath) || ! is_readable($filePath)) {
            Log::error('Telegram sendDocument: file is missing or unreadable.', ['path' => $filePath]);

            return null;
        }

        $url = rtrim($this->baseUrl, '/').'/bot'.$this->token.'/sendDocument';
        $uploadName = $fileName ?: basename($filePath);
        $contents = @file_get_contents($filePath);

        if ($contents === false) {
            Log::error('Telegram sendDocument: failed to read file contents.', ['path' => $filePath]);

            return null;
        }

        try {
            $multipart = [
                'chat_id' => (string) $chatId,
                'parse_mode' => 'HTML',
            ];

            if ($caption !== '') {
                $multipart['caption'] = mb_substr($caption, 0, 1024);
            }

            $response = Http::timeout(90)
                ->attach('document', $contents, $uploadName)
                ->post($url, $multipart);

            if ($response->successful()) {
                $body = $response->json();

                if (! ($body['ok'] ?? false)) {
                    Log::warning('Telegram sendDocument returned ok=false', [
                        'description' => $body['description'] ?? 'Unknown error',
                        'file' => $uploadName,
                    ]);

                    return null;
                }

                $result = $body['result'] ?? null;

                return is_array($result) ? $result : [];
            }

            Log::error('Telegram sendDocument HTTP error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'file' => $uploadName,
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('Telegram sendDocument exception', [
                'error' => $e->getMessage(),
                'file' => $uploadName,
            ]);

            return null;
        }
    }

    /**
     | Oddiy xabar yuborish.
     */
    public function sendMessage(int $chatId, string $text, ?array $replyMarkup = null): ?array
    {
        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        return $this->callApi('sendMessage', $payload);
    }

    /**
     | Telefon raqamni ulashish tugmali klaviatura yuborish.
     */
    public function requestContact(int $chatId, string $text): ?array
    {
        $replyMarkup = [
            'keyboard' => [
                [
                    [
                        'text' => '📱 Telefon raqamni ulashish',
                        'request_contact' => true,
                    ],
                ],
            ],
            'resize_keyboard' => true,
            'one_time_keyboard' => true,
        ];

        return $this->sendMessage($chatId, $text, $replyMarkup);
    }

    /**
     | Inline tugmalar bilan xabar yuborish (tasdiqlash uchun).
     */
    public function sendInlineConfirm(int $chatId, string $text, string $confirmData, string $cancelData): ?array
    {
        $replyMarkup = [
            'inline_keyboard' => [
                [
                    ['text' => '✅ Tasdiqlayman', 'callback_data' => $confirmData],
                    ['text' => '❌ Bekor qilish', 'callback_data' => $cancelData],
                ],
            ],
        ];

        return $this->sendMessage($chatId, $text, $replyMarkup);
    }

    /**
     | Callback queryga javob berish (inline tugmalar uchun).
     */
    public function answerCallbackQuery(string $callbackQueryId, string $text = ''): ?array
    {
        return $this->callApi('answerCallbackQuery', [
            'callback_query_id' => $callbackQueryId,
            'text' => $text,
            'show_alert' => false,
        ]);
    }

    /**
     | Xabarni tahrirlash (inline tugmalarni o'chirish uchun).
     */
    public function editMessageText(int $chatId, int $messageId, string $text, ?array $replyMarkup = null): ?array
    {
        $payload = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        return $this->callApi('editMessageText', $payload);
    }

    /**
     | Inline tugmalarni o'chirish (xabarni tahrirlamasdan).
     */
    public function editMessageReplyMarkup(int $chatId, int $messageId, ?array $replyMarkup = null): ?array
    {
        $payload = [
            'chat_id' => $chatId,
            'message_id' => $messageId,
        ];

        if ($replyMarkup !== null) {
            $payload['reply_markup'] = $replyMarkup;
        }

        return $this->callApi('editMessageReplyMarkup', $payload);
    }

    /**
     | Telegram'ga webhook manzilini ro'yxatdan o'tkazish.
     */
    public function setWebhook(string $url, string $secretToken): ?array
    {
        return $this->callApi('setWebhook', [
            'url' => $url,
            'secret_token' => $secretToken,
            'allowed_updates' => self::ALLOWED_UPDATES,
        ]);
    }

    /**
     | Webhook qabul qiladigan yangilanish turlari. Kanal postlari (channel_post, edited_channel_post)
     | va bot kanalga qo'shilishi (my_chat_member) ham shu yerda — aks holda Telegram ularni yubormaydi.
     */
    public const ALLOWED_UPDATES = ['message', 'callback_query', 'channel_post', 'edited_channel_post', 'my_chat_member'];

    /** Bot API faqat 20 MB gacha fayllarni yuklab berishga ruxsat beradi. */
    public const MAX_DOWNLOAD_BYTES = 20 * 1024 * 1024;

    public function getWebhookInfo(): ?array
    {
        return $this->callApi('getWebhookInfo');
    }

    public function getChat(int|string $chatId): ?array
    {
        return $this->callApi('getChat', ['chat_id' => $chatId]);
    }

    public function getChatMember(int|string $chatId, int $userId): ?array
    {
        return $this->callApi('getChatMember', ['chat_id' => $chatId, 'user_id' => $userId]);
    }

    public function getFile(string $fileId): ?array
    {
        return $this->callApi('getFile', ['file_id' => $fileId]);
    }

    /**
     | Telegram serveridagi faylni vaqtinchalik faylga yuklab olish.
     | Hajm chegarasidan oshsa yoki xato bo'lsa null qaytaradi (sayt yiqilmaydi).
     | Chaqiruvchi ishlatib bo'lgach faylni o'chirishi kerak.
     */
    public function downloadFile(string $fileId, int $maxBytes = self::MAX_DOWNLOAD_BYTES): ?string
    {
        if ($this->token === '') {
            return null;
        }

        $file = $this->getFile($fileId);
        $remotePath = (string) ($file['file_path'] ?? '');
        if ($remotePath === '' || (int) ($file['file_size'] ?? 0) > $maxBytes) {
            return null;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'tgf_');
        if ($tmp === false) {
            return null;
        }

        try {
            $url = rtrim($this->baseUrl, '/').'/file/bot'.$this->token.'/'.ltrim($remotePath, '/');
            $response = Http::timeout(45)->get($url);
            $body = $response->successful() ? $response->body() : '';

            if ($body === '' || strlen($body) > $maxBytes || file_put_contents($tmp, $body) === false) {
                @unlink($tmp);

                return null;
            }

            return $tmp;
        } catch (\Throwable $e) {
            @unlink($tmp);
            Log::warning('Telegram file download failed', ['error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     | Bot buyruqlarini Telegram Menu ga ro'yxatdan o'tkazish.
     */
    public function setMyCommands(array $commands, ?array $scope = null, string $languageCode = ''): ?array
    {
        $payload = [
            'commands' => $commands,
        ];
        if ($scope !== null) {
            $payload['scope'] = $scope;
        }
        if ($languageCode !== '') {
            $payload['language_code'] = $languageCode;
        }

        return $this->callApi('setMyCommands', $payload);
    }

    /**
     | Telegram serveridagi joriy buyruqlarni olish.
     */
    public function getMyCommands(?array $scope = null, string $languageCode = ''): ?array
    {
        $payload = [];
        if ($scope !== null) {
            $payload['scope'] = $scope;
        }
        if ($languageCode !== '') {
            $payload['language_code'] = $languageCode;
        }

        return $this->callApi('getMyCommands', $payload);
    }

    /**
     | Barcha bot buyruqlarini o'chirish (scope bo'yicha reset).
     */
    public function deleteMyCommands(?array $scope = null, string $languageCode = ''): ?array
    {
        $payload = [];
        if ($scope !== null) {
            $payload['scope'] = $scope;
        }
        if ($languageCode !== '') {
            $payload['language_code'] = $languageCode;
        }

        return $this->callApi('deleteMyCommands', $payload);
    }

    /**
     | Chat Menu tugmasini sozlash (type: commands, web_app, default).
     */
    public function setChatMenuButton(?array $menuButton = null, ?int $chatId = null): ?array
    {
        $payload = [
            'menu_button' => $menuButton ?? ['type' => 'commands'],
        ];
        if ($chatId !== null) {
            $payload['chat_id'] = $chatId;
        }

        return $this->callApi('setChatMenuButton', $payload);
    }

    /**
     | Webhookni o'chirish.
     */
    public function deleteWebhook(): ?array
    {
        return $this->callApi('deleteWebhook');
    }

    /**
     | Bot ma'lumotlarini olish (test uchun).
     */
    public function getMe(): ?array
    {
        return $this->callApi('getMe');
    }

    /**
     | getUpdates — webhook o'rniga polling uchun.
     */
    public function getUpdates(int $timeout = 30): array
    {
        $result = $this->callApi('getUpdates', [
            'timeout' => $timeout,
        ]);

        return is_array($result) ? $result : [];
    }

    /**
     | Update ni qayta ishlash tugallanganini belgilash.
     */
    public function markUpdateProcessed(int $updateId): ?array
    {
        return $this->callApi('getUpdates', [
            'offset' => $updateId + 1,
            'limit' => 1,
        ]);
    }

    /**
     | Telegram API ga so'rov yuborish.
     */
    private function callApi(string $method, array $data = []): ?array
    {
        if ($this->token === '') {
            Log::error('Telegram Bot Token is not configured.');

            return null;
        }

        $url = rtrim($this->baseUrl, '/').'/bot'.$this->token.'/'.$method;

        try {
            $response = Http::timeout(10)->post($url, $data);

            if ($response->successful()) {
                $body = $response->json();

                if (! ($body['ok'] ?? false)) {
                    Log::warning('Telegram API returned ok=false', [
                        'method' => $method,
                        'description' => $body['description'] ?? 'Unknown error',
                    ]);

                    return null;
                }

                $result = $body['result'] ?? null;
                // Telegram ba'zi metodlarda (masalan, answerCallbackQuery) true qaytaradi
                return is_array($result) ? $result : ($result === true ? [] : null);
            }

            Log::error('Telegram API HTTP error', [
                'method' => $method,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('Telegram API exception', [
                'method' => $method,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
