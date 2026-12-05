<?php

namespace App\Services\TelegramChannel;

use App\Models\CalendarEvent;
use App\Models\Post;
use App\Models\TelegramChannelPost;
use App\Models\User;
use App\Services\TelegramNotifier;
use App\Services\TelegramService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Telegram kanal → sayt.
 *
 * Oqim:
 *   1. Bot kanalga admin qilinadi → super adminga Telegram'da "Ulash / Yo'q" tugmalari keladi
 *      (yoki admin panelda @username kiritib ulanadi). Begona kanallarning postlari hech qachon saytga chiqmaydi.
 *   2. Ulangan kanalga post qo'yilsa → yangilik yoki taqvim tadbiri yaratiladi, rasm/video saytga yuklanadi.
 *      Albom (bir nechta rasm) bitta yangilikka yig'iladi.
 *   3. Post kanalda tahrirlansa → saytdagi matn ham yangilanadi. #saytga_emas qo'shilsa → saytdan olinadi.
 *
 * Har bir Telegram xabari telegram_channel_posts jadvalida bitta yozuv — takroriy webhook xavfsiz (idempotent).
 */
class ChannelImporter
{
    private const REJECTED = 'Admin rad etdi';

    public function __construct(
        private readonly ChannelSettings $settings,
        private readonly ChannelPostClassifier $classifier,
        private readonly ChannelMediaImporter $media,
        private readonly TelegramService $telegram,
        private readonly TelegramNotifier $notifier,
        private readonly ChannelCategoryResolver $categories,
    ) {
    }

    public static function isChannelUpdate(array $update): bool
    {
        if (isset($update['channel_post']) || isset($update['edited_channel_post'])) {
            return true;
        }

        return ($update['my_chat_member']['chat']['type'] ?? null) === 'channel';
    }

    public function handleUpdate(array $update): void
    {
        try {
            if (isset($update['my_chat_member'])) {
                $this->onMembershipChange($update['my_chat_member']);
            } elseif (isset($update['channel_post'])) {
                $this->onPost($update['channel_post'], false);
            } elseif (isset($update['edited_channel_post'])) {
                $this->onPost($update['edited_channel_post'], true);
            }
        } catch (\Throwable $e) {
            Log::error('telegram_channel.update_failed', [
                'update_id' => $update['update_id'] ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    // ─────────────────────────────────────────────────────────── kanalni ulash

    private function onMembershipChange(array $change): void
    {
        $chat = $change['chat'] ?? [];
        if (($chat['type'] ?? null) !== 'channel') {
            return;
        }

        $chatId = (int) $chat['id'];
        $status = (string) ($change['new_chat_member']['status'] ?? '');

        if ($status === 'administrator') {
            if ($this->settings->isLinked($chatId)) {
                $this->settings->refreshInfo($chat['title'] ?? null, $chat['username'] ?? null);

                return;
            }
            $this->offerLink($chat);

            return;
        }

        if (in_array($status, ['left', 'kicked', 'member', 'restricted'], true) && $this->settings->isLinked($chatId)) {
            $this->notifier->staff([User::ROLE_SUPER_ADMIN], '⚠️ <b>Bot «'.TelegramNotifier::e($chat['title'] ?? '').'» kanalida endi admin emas.</b>'
                ."\nKanal postlari saytga tushmaydi. Botni qayta admin qiling.");
        }
    }

    /** Ulanmagan kanal: super adminlardan ruxsat so'raymiz (bir marta). */
    private function offerLink(array $chat): void
    {
        $chatId = (int) $chat['id'];
        $pending = $this->settings->pending();

        if ($this->settings->linkedChatId() !== null || ($pending !== null && $pending['chat_id'] === $chatId)) {
            return;
        }

        $this->settings->setPending($chatId, $chat['title'] ?? null, $chat['username'] ?? null);

        $title = TelegramNotifier::e($chat['title'] ?? 'Nomsiz kanal');
        $username = filled($chat['username'] ?? null) ? ' (@'.TelegramNotifier::e($chat['username']).')' : '';
        $text = "📢 <b>Bot «{$title}»{$username} kanaliga admin qilindi.</b>\n\n"
            ."Shu kanaldagi postlar saytga avtomatik chiqsinmi?\n"
            ."• Oddiy postlar → <b>Yangiliklar</b>\n"
            ."• Sana va tadbir haqidagi postlar → <b>Taqvim</b>\n\n"
            ."Ulashdan oldin kanalga qo'yilgan postlar ham saytga qo'shiladi.";

        $markup = ['inline_keyboard' => [[
            ['text' => '✅ Ulash', 'callback_data' => 'tgch_link:'.$chatId],
            ['text' => "❌ Yo'q", 'callback_data' => 'tgch_ignore:'.$chatId],
        ]]];

        foreach ($this->notifier->staffChatIds([User::ROLE_SUPER_ADMIN]) as $adminChatId) {
            $this->telegram->sendMessage($adminChatId, $text, $markup);
        }
    }

    /** Telegram'dagi "Ulash" / "Yo'q" tugmasi. Faqat super admin bosa oladi. */
    public function handleLinkCallback(string $data, int $fromChatId, string $callbackId, array $callbackQuery): bool
    {
        if (preg_match('/^tgch_(ok|no):(\d+)$/', $data, $m)) {
            return $this->handleApprovalCallback($m[1], (int) $m[2], $fromChatId, $callbackId, $callbackQuery);
        }

        if (! preg_match('/^tgch_(link|ignore):(-?\d+)$/', $data, $m)) {
            return false;
        }

        if (! $this->telegram->isAdminChat($fromChatId)) {
            $this->telegram->answerCallbackQuery($callbackId, 'Faqat super admin kanal ulay oladi.');

            return true;
        }

        $channelId = (int) $m[2];
        $pending = $this->settings->pending();
        $messageId = (int) ($callbackQuery['message']['message_id'] ?? 0);

        if ($m[1] === 'ignore') {
            if ($pending && $pending['chat_id'] === $channelId) {
                $this->settings->clearPending();
            }
            TelegramChannelPost::query()->where('chat_id', $channelId)->where('status', TelegramChannelPost::STATUS_AWAITING_LINK)->delete();
            $this->telegram->answerCallbackQuery($callbackId, 'Kanal ulanmadi.');
            if ($messageId) {
                $this->telegram->editMessageText($fromChatId, $messageId, "❌ Kanal saytga ulanmadi.\nKerak bo'lsa, admin paneldagi «Telegram kanal» bo'limidan ulashingiz mumkin.");
            }

            return true;
        }

        if ($this->settings->linkedChatId() !== null && ! $this->settings->isLinked($channelId)) {
            $this->telegram->answerCallbackQuery($callbackId, 'Saytga boshqa kanal ulangan. Avval uni admin panelda uzing.');

            return true;
        }

        $title = $pending['title'] ?? null;
        $username = $pending['username'] ?? null;
        if (! $pending || $pending['chat_id'] !== $channelId) {
            $chat = $this->telegram->getChat($channelId) ?? [];
            $title = $chat['title'] ?? $title;
            $username = $chat['username'] ?? $username;
        }

        $this->settings->link($channelId, $title, $username);
        $this->telegram->answerCallbackQuery($callbackId, 'Kanal ulandi ✅');
        if ($messageId) {
            $this->telegram->editMessageText($fromChatId, $messageId, '✅ <b>«'.TelegramNotifier::e($title ?? '').'» kanali saytga ulandi.</b>'
                ."\nEndi kanal postlari saytda avtomatik chiqadi.");
        }

        $this->importAwaiting($channelId);

        return true;
    }

    /**
     * Admin panelidan @username yoki ID orqali ulash.
     *
     * @return array{ok: bool, message: string}
     */
    public function linkByReference(string $reference): array
    {
        $reference = trim($reference);
        if (preg_match('#(?:t\.me|telegram\.me)/([A-Za-z0-9_]{4,})#', $reference, $m)) {
            $reference = $m[1];
        }
        if ($reference !== '' && ! preg_match('/^-?\d+$/', $reference)) {
            $reference = '@'.ltrim($reference, '@');
        }

        $chat = $reference !== '' ? $this->telegram->getChat($reference) : null;
        if (! $chat) {
            return ['ok' => false, 'message' => "Kanal topilmadi. @username to'g'ri ekanini va bot kanalga admin qilinganini tekshiring."];
        }
        if (($chat['type'] ?? null) !== 'channel') {
            return ['ok' => false, 'message' => "Bu kanal emas (guruh yoki shaxsiy chat). Telegram kanal manzilini kiriting."];
        }

        $bot = $this->telegram->getMe();
        $member = $bot ? $this->telegram->getChatMember((int) $chat['id'], (int) $bot['id']) : null;
        if (($member['status'] ?? null) !== 'administrator') {
            return ['ok' => false, 'message' => 'Bot bu kanalda admin emas. Avval botni kanalga admin qilib qo\'shing.'];
        }

        $this->settings->link((int) $chat['id'], $chat['title'] ?? null, $chat['username'] ?? null);
        $imported = $this->importAwaiting((int) $chat['id']);

        return ['ok' => true, 'message' => '«'.($chat['title'] ?? 'Kanal').'» ulandi.'.($imported > 0 ? " Kutib turgan {$imported} ta post saytga qo'shildi." : '')];
    }

    private function importAwaiting(int $channelId): int
    {
        $records = TelegramChannelPost::query()
            ->where('chat_id', $channelId)
            ->where('status', TelegramChannelPost::STATUS_AWAITING_LINK)
            ->orderBy('message_id')
            ->get();

        foreach ($records as $record) {
            $this->import($record, (array) $record->message);
        }

        return $records->count();
    }

    // ───────────────────────────────────────────────────────────── postlar

    private function onPost(array $message, bool $edited): void
    {
        $chat = $message['chat'] ?? [];
        if (($chat['type'] ?? null) !== 'channel' || empty($message['message_id'])) {
            return;
        }

        $chatId = (int) $chat['id'];

        if (! $this->settings->isLinked($chatId)) {
            $this->holdForUnlinkedChannel($chat, $message);

            return;
        }

        $this->settings->refreshInfo($chat['title'] ?? null, $chat['username'] ?? null);

        $record = TelegramChannelPost::query()->firstOrNew([
            'chat_id' => $chatId,
            'message_id' => (int) $message['message_id'],
        ]);

        if ($edited && $record->exists && $record->status !== TelegramChannelPost::STATUS_AWAITING_LINK) {
            $this->applyEdit($record, $message);

            return;
        }

        if ($record->exists && (in_array($record->status, [TelegramChannelPost::STATUS_IMPORTED, TelegramChannelPost::STATUS_AWAITING_APPROVAL], true)
            || $record->error === self::REJECTED)) {
            return; // Telegram webhookni qayta yuborgan — allaqachon qo'shilgan, tasdiq kutmoqda yoki rad etilgan.
        }

        if (! $this->settings->enabled()) {
            $this->fill($record, $message)->fill([
                'status' => TelegramChannelPost::STATUS_SKIPPED,
                'error' => 'Import admin panelda o‘chirilgan',
            ])->save();

            return;
        }

        if ($this->askApproval($record, $message)) {
            return;
        }

        $this->import($record, $message);
    }

    /**
     * Yangi post saytga super admin Telegram'da tasdiqlagandan keyin chiqadi. Albom uchun bitta so'rov.
     * Telegram'i ulangan super admin bo'lmasa — avvalgidek darhol qo'shiladi.
     */
    private function askApproval(TelegramChannelPost $record, array $message): bool
    {
        $admins = $this->notifier->staffChatIds([User::ROLE_SUPER_ADMIN]);
        $this->fill($record, $message);
        if ($admins === [] || ChannelText::controlTag((string) $record->text) === 'skip'
            || ($record->media_group_id && $this->groupLeader($record))) {
            return false; // #saytga_emas yoki tasdiqlangan albomning kech kelgan rasmi
        }

        $record->fill(['status' => TelegramChannelPost::STATUS_AWAITING_APPROVAL, 'error' => null])->save();

        // Albom rasmlari alohida xabar bo'lib keladi — so'rov faqat birinchisiga yuboriladi.
        if ($record->media_group_id && ! Cache::add('tgch-ask:'.$record->chat_id.':'.$record->media_group_id, $record->id, now()->addDays(7))) {
            return true;
        }

        $media = $this->media->describe($message);
        $preview = trim(ChannelText::withoutControlTags((string) $record->text));
        $text = "📝 <b>Kanalga yangi post qo'yildi.</b>\nSaytga qo'shilsinmi?\n\n"
            .($preview !== '' ? TelegramNotifier::e(Str::limit($preview, 600)) : '<i>(matnsiz '.($media['type'] ?? 'post').')</i>')
            ."\n\n".'<a href="'.e($record->telegramUrl($this->settings->username())).'">Postni Telegram\'da ko\'rish</a>';

        $markup = ['inline_keyboard' => [[
            ['text' => '✅ Tasdiqlash', 'callback_data' => 'tgch_ok:'.$record->id],
            ['text' => '❌ Rad etish', 'callback_data' => 'tgch_no:'.$record->id],
        ]]];

        foreach ($admins as $adminChatId) {
            $this->telegram->sendMessage($adminChatId, $text, $markup);
        }

        return true;
    }

    /** "Tasdiqlash" / "Rad etish" tugmasi. Faqat super admin bosa oladi. */
    private function handleApprovalCallback(string $action, int $recordId, int $fromChatId, string $callbackId, array $callbackQuery): bool
    {
        if (! $this->telegram->isAdminChat($fromChatId)) {
            $this->telegram->answerCallbackQuery($callbackId, 'Faqat super admin tasdiqlay oladi.');

            return true;
        }

        $record = TelegramChannelPost::query()->find($recordId);
        $group = $record ? $this->groupRecords($record)->where('status', TelegramChannelPost::STATUS_AWAITING_APPROVAL) : collect();
        $messageId = (int) ($callbackQuery['message']['message_id'] ?? 0);

        // Bir nechta super admin bir vaqtda bossa — faqat birinchisi hisoblanadi.
        if ($group->isEmpty() || ! Cache::add('tgch-decided:'.$recordId, 1, now()->addDays(7))) {
            $this->telegram->answerCallbackQuery($callbackId, 'Bu post allaqachon ko‘rib chiqilgan.');
            if ($messageId) {
                $this->telegram->editMessageText($fromChatId, $messageId, 'ℹ️ Bu post allaqachon ko‘rib chiqilgan.');
            }

            return true;
        }

        if ($action === 'no') {
            foreach ($group as $item) {
                $item->fill(['status' => TelegramChannelPost::STATUS_SKIPPED, 'kind' => TelegramChannelPost::KIND_SKIP, 'error' => self::REJECTED])->save();
            }
            $this->telegram->answerCallbackQuery($callbackId, 'Rad etildi.');
            if ($messageId) {
                $this->telegram->editMessageText($fromChatId, $messageId, "❌ Post rad etildi — saytga chiqmaydi.");
            }

            return true;
        }

        $this->telegram->answerCallbackQuery($callbackId, 'Saytga qo‘shilmoqda…');
        // Matnli xabar birinchi bo'lsin — sarlavha shundan olinadi.
        foreach ($group->sortBy(fn ($r) => [blank($r->text) ? 1 : 0, $r->message_id]) as $item) {
            $this->import($item, (array) $item->message);
        }

        $post = $record->fresh()->post;
        if ($messageId) {
            $this->telegram->editMessageText($fromChatId, $messageId, '✅ <b>Post saytga qo‘shildi.</b>'
                .($post ? "\n".'<a href="'.e(route('post.show', $post)).'">Saytda ko‘rish</a>' : ''));
        }

        // 20 MB+ video bo'lsa — javobdan keyin MTProto orqali yuklanadi.
        app()->terminating(static function (): void {
            if ((int) ini_get('max_execution_time') !== 0) {
                @set_time_limit(900);
            }
            \Illuminate\Support\Facades\Artisan::call('telegram:fetch-large-videos');
        });

        return true;
    }

    /** Ulanmagan kanal: faqat kutilayotgan (pending) kanal postlarini saqlab qo'yamiz, boshqalarini e'tiborsiz qoldiramiz. */
    private function holdForUnlinkedChannel(array $chat, array $message): void
    {
        $chatId = (int) $chat['id'];

        if ($this->settings->linkedChatId() === null) {
            $this->offerLink($chat);
        }

        $pending = $this->settings->pending();
        if (! $pending || $pending['chat_id'] !== $chatId) {
            return;
        }

        $record = TelegramChannelPost::query()->firstOrNew(['chat_id' => $chatId, 'message_id' => (int) $message['message_id']]);
        $this->fill($record, $message)->fill(['status' => TelegramChannelPost::STATUS_AWAITING_LINK])->save();
    }

    private function fill(TelegramChannelPost $record, array $message): TelegramChannelPost
    {
        return $record->fill([
            'media_group_id' => isset($message['media_group_id']) ? (string) $message['media_group_id'] : null,
            'text' => ChannelText::fromMessage($message) ?: null,
            'message' => $message,
            'posted_at' => isset($message['date']) ? CarbonImmutable::createFromTimestamp((int) $message['date']) : now(),
        ]);
    }

    /**
     * Bitta xabarni saytga qo'shish. $forceKind — admin qo'lda tanlagan tur.
     */
    public function import(TelegramChannelPost $record, array $message, ?string $forceKind = null): TelegramChannelPost
    {
        $this->fill($record, $message);
        $lockKey = 'tgch:'.$record->chat_id.':'.($record->media_group_id ?: 'm'.$record->message_id);

        // Albom rasmlari bir vaqtda (parallel webhooklar) keladi — bitta guruhni navbat bilan ishlaymiz.
        return Cache::lock($lockKey, 120)->block(60, function () use ($record, $message, $forceKind) {
            try {
                $sibling = $record->media_group_id ? $this->groupLeader($record) : null;

                if ($sibling) {
                    $this->attachToGroup($sibling, $record, $message);
                } else {
                    $this->createEntity($record, $message, $forceKind);
                }
            } catch (\Throwable $e) {
                Log::error('telegram_channel.import_failed', ['message_id' => $record->message_id, 'error' => $e->getMessage()]);
                $record->fill(['status' => TelegramChannelPost::STATUS_FAILED, 'error' => Str::limit($e->getMessage(), 480)])->save();
                $this->notifier->admins('❗️ <b>Kanal postini saytga qo\'shib bo\'lmadi</b>'
                    ."\nXabar #{$record->message_id}: ".TelegramNotifier::e(Str::limit($e->getMessage(), 200)), [
                        'Telegram kanal sozlamalari' => route('admin.telegram-channel.index'),
                    ]);
            }

            return $record;
        });
    }

    private function groupLeader(TelegramChannelPost $record): ?TelegramChannelPost
    {
        return TelegramChannelPost::query()
            ->where('chat_id', $record->chat_id)
            ->where('media_group_id', $record->media_group_id)
            ->where('status', TelegramChannelPost::STATUS_IMPORTED)
            ->where('id', '!=', $record->id ?? 0)
            ->where(fn ($q) => $q->whereNotNull('post_id')->orWhereNotNull('calendar_event_id'))
            ->orderBy('message_id')
            ->first();
    }

    private function createEntity(TelegramChannelPost $record, array $message, ?string $forceKind): void
    {
        $text = (string) $record->text;
        $postedAt = CarbonImmutable::instance($record->posted_at ?? now())->setTimezone('Asia/Tashkent');
        $decision = $this->classifier->classify($text, $postedAt, $this->settings->detectCalendar());

        if ($forceKind !== null) {
            $decision['kind'] = $forceKind;
            $decision['reason'] = 'admin tanladi';
            if ($forceKind === TelegramChannelPost::KIND_CALENDAR && ! $decision['date']) {
                $parsed = app(EventDateParser::class)->parse($text, $postedAt);
                $decision['date'] = $parsed['date'] ?? $postedAt->startOfDay();
                $decision['time'] = $parsed['time'] ?? null;
            }
        }

        if ($decision['kind'] === TelegramChannelPost::KIND_SKIP) {
            $record->fill(['kind' => TelegramChannelPost::KIND_SKIP, 'status' => TelegramChannelPost::STATUS_SKIPPED, 'error' => $decision['reason']])->save();

            return;
        }

        $clean = ChannelText::withoutControlTags($text);
        ['title' => $title, 'body' => $body] = ChannelText::splitTitle($clean);
        $sourceUrl = $record->telegramUrl($this->settings->username());

        if ($decision['kind'] === TelegramChannelPost::KIND_CALENDAR) {
            $event = CalendarEvent::query()->create([
                'title' => Str::limit($title !== '' ? $title : 'Tadbir', 250, ''),
                'body' => trim(($body !== '' ? $body."\n\n" : '').'Batafsil: '.$sourceUrl),
                'event_date' => $decision['date']->toDateString(),
                'time_note' => $decision['time'],
                'sort_order' => 0,
            ]);

            $record->fill([
                'kind' => TelegramChannelPost::KIND_CALENDAR,
                'status' => TelegramChannelPost::STATUS_IMPORTED,
                'calendar_event_id' => $event->id,
                'post_id' => null,
                'error' => null,
            ])->save();

            return;
        }

        $media = $this->media->describe($message);
        $image = null;
        $videoPath = null;
        $videoUrl = null;

        if ($media && $media['type'] === 'photo') {
            $image = $this->media->storeImage($media['file_id']);
        } elseif ($media && $media['type'] === 'video') {
            $videoPath = $this->media->storeVideo($media['file_id'], $media['mime'], $media['size']);
            if ($videoPath === null && $this->settings->username()) {
                $videoUrl = $sourceUrl; // Katta video: Telegram pleyeri orqali ko'rsatiladi.
            }
            if ($media['thumb_id']) {
                $image = $this->media->storeImage($media['thumb_id']);
            }
        }

        $image ??= $this->media->storeDefaultCover();
        if ($image === null) {
            throw new \RuntimeException('Post muqovasini saqlab bo‘lmadi (storage yozilmayapti).');
        }

        if ($title === '') {
            $title = ($videoPath || $videoUrl ? 'Video' : 'Yangilik').' — '.$postedAt->format('d.m.Y');
        }

        $post = Post::query()->create([
            'title' => $title,
            'slug' => $this->uniqueSlug($title, $record->message_id),
            // Admin aniq kategoriya tanlagan bo'lsa — o'sha; aks holda mavzuga qarab (kerak bo'lsa yangisi yaratiladi).
            'category_id' => $this->settings->categoryId() ?? $this->categories->resolve($clean, $this->settings->username())->id,
            'post_kind' => ($videoPath || $videoUrl) ? 'video_news' : 'general',
            'short_content' => ChannelText::excerpt($body !== '' ? $body : $title),
            'content' => $body !== '' ? $body : $title,
            'image' => $image,
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
            'gallery' => [],
            'source_url' => $sourceUrl,
        ]);

        $record->fill([
            'kind' => TelegramChannelPost::KIND_NEWS,
            'status' => TelegramChannelPost::STATUS_IMPORTED,
            'post_id' => $post->id,
            'calendar_event_id' => null,
            'error' => $media && $media['type'] === 'video' && ! $videoPath
                ? ($videoUrl ? 'Video 20 MB dan katta — Telegram pleyeri orqali ko‘rsatiladi' : 'Video 20 MB dan katta va kanal yopiq — video saytga yuklanmadi')
                : null,
        ])->save();

        Cache::forget('sitemap_urls');
    }

    /** Albomning keyingi rasmi/videosi — birinchi yaratilgan postga qo'shiladi. */
    private function attachToGroup(TelegramChannelPost $leader, TelegramChannelPost $record, array $message): void
    {
        $post = $leader->post;
        $record->fill(['kind' => $leader->kind, 'post_id' => $leader->post_id, 'calendar_event_id' => $leader->calendar_event_id]);

        if ($post) {
            $media = $this->media->describe($message);
            if ($media && $media['type'] === 'photo') {
                $path = $this->media->storeImage($media['file_id']);
                if ($path) {
                    $post->gallery = array_values(array_merge((array) ($post->gallery ?? []), [$path]));
                }
            } elseif ($media && $media['type'] === 'video' && ! $post->video_path && ! $post->video_url) {
                $post->video_path = $this->media->storeVideo($media['file_id'], $media['mime'], $media['size']);
                if (! $post->video_path && $this->settings->username()) {
                    $post->video_url = $record->telegramUrl($this->settings->username()); // 20 MB+ — Telegram pleyeri
                }
                if ($post->video_path || $post->video_url) {
                    $post->post_kind = 'video_news';
                }
            }

            // Albom izohi ba'zan birinchi bo'lmagan rasmda keladi — sarlavhasiz postga matnni qo'shamiz.
            if (blank($leader->text) && filled($record->text) && ChannelText::controlTag((string) $record->text) !== 'skip') {
                $this->applyText($post, (string) $record->text);
                $leader->forceFill(['text' => $record->text])->save();
            }

            $post->save();
        }

        $record->fill(['status' => TelegramChannelPost::STATUS_IMPORTED, 'error' => null])->save();
    }

    private function applyEdit(TelegramChannelPost $record, array $message): void
    {
        $text = ChannelText::fromMessage($message);
        $record->fill(['text' => $text ?: null, 'message' => $message, 'edited_at' => now()])->save();

        if (ChannelText::controlTag($text) === 'skip') {
            $this->removeFromSite($record);

            return;
        }

        if ($record->post) {
            $this->applyText($record->post, $text);
            $record->post->save();
        } elseif ($record->calendarEvent) {
            ['title' => $title, 'body' => $body] = ChannelText::splitTitle(ChannelText::withoutControlTags($text));
            $parsed = app(EventDateParser::class)->parse($text, CarbonImmutable::instance($record->posted_at ?? now())->setTimezone('Asia/Tashkent'));
            $record->calendarEvent->update(array_filter([
                'title' => $title !== '' ? Str::limit($title, 250, '') : null,
                'body' => trim(($body !== '' ? $body."\n\n" : '').'Batafsil: '.$record->telegramUrl($this->settings->username())),
                'event_date' => isset($parsed['date']) ? $parsed['date']->toDateString() : null,
                'time_note' => $parsed['time'] ?? null,
            ], fn ($v) => $v !== null));
        } elseif (in_array($record->status, [TelegramChannelPost::STATUS_SKIPPED, TelegramChannelPost::STATUS_FAILED], true)
            && $this->settings->enabled()) {
            // Avval o'tkazib yuborilgan post #saytga_emas olib tashlansa — endi qo'shamiz.
            $this->import($record, $message);
        }
    }

    private function applyText(Post $post, string $text): void
    {
        ['title' => $title, 'body' => $body] = ChannelText::splitTitle(ChannelText::withoutControlTags($text));
        if ($title === '') {
            return;
        }

        $post->title = $title;
        $post->short_content = ChannelText::excerpt($body !== '' ? $body : $title);
        $post->content = $body !== '' ? $body : $title;
    }

    /** Saytdagi yangilik/tadbirni o'chiradi (kanaldagi post qoladi). Albomning barcha yozuvlari birga belgilanadi. */
    public function removeFromSite(TelegramChannelPost $record): void
    {
        $group = $this->groupRecords($record);

        $record->post?->delete();
        $record->calendarEvent?->delete();

        foreach ($group as $item) {
            $item->fill(['status' => TelegramChannelPost::STATUS_SKIPPED, 'kind' => TelegramChannelPost::KIND_SKIP, 'post_id' => null, 'calendar_event_id' => null, 'error' => 'Saytdan olib tashlandi'])->save();
        }
    }

    /** Admin "boshqa turga o'tkazish" yoki "qayta urinish" — butun albom qayta ishlanadi. */
    public function reimport(TelegramChannelPost $record, ?string $forceKind): void
    {
        $group = $this->groupRecords($record);
        $record->post?->delete();
        $record->calendarEvent?->delete();

        foreach ($group as $item) {
            $item->fill(['status' => TelegramChannelPost::STATUS_FAILED, 'post_id' => null, 'calendar_event_id' => null, 'kind' => null])->save();
        }

        // Matnli xabar birinchi bo'lsin — sarlavha shundan olinadi.
        $ordered = $group->sortBy(fn ($r) => [blank($r->text) ? 1 : 0, $r->message_id])->values();
        foreach ($ordered as $item) {
            $this->import($item->fresh(), (array) $item->message, $forceKind);
        }
    }

    /** @return \Illuminate\Support\Collection<int, TelegramChannelPost> */
    private function groupRecords(TelegramChannelPost $record)
    {
        if (! $record->media_group_id) {
            return collect([$record]);
        }

        return TelegramChannelPost::query()
            ->where('chat_id', $record->chat_id)
            ->where('media_group_id', $record->media_group_id)
            ->orderBy('message_id')
            ->get();
    }

    private function uniqueSlug(string $title, int $messageId): string
    {
        $base = Str::limit(Str::slug($title), 80, '') ?: 'telegram-post';
        $slug = $base;

        if (Post::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$messageId;
        }
        $i = 2;
        while (Post::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$messageId.'-'.$i++;
        }

        return $slug;
    }
}
