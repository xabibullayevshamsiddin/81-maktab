<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\TelegramChannelPost;
use App\Services\TelegramChannel\ChannelImporter;
use App\Services\TelegramChannel\ChannelSettings;
use App\Services\TelegramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Admin → Telegram kanal: kanalni ulash, import sozlamalari, webhook va import jurnali.
 */
class AdminTelegramChannelController extends Controller
{
    public function __construct(
        private readonly ChannelSettings $settings,
        private readonly ChannelImporter $importer,
        private readonly TelegramService $telegram,
    ) {
    }

    public function index(Request $request): View
    {
        $ready = Schema::hasTable('telegram_channel_posts');
        $filter = (string) $request->query('status', '');

        $records = $ready
            ? TelegramChannelPost::query()
                ->with(['post:id,title,slug,category_id', 'post.category:id,name', 'calendarEvent:id,title,event_date'])
                ->when(in_array($filter, ['imported', 'skipped', 'failed', 'awaiting_link', 'awaiting_approval'], true), fn ($q) => $q->where('status', $filter))
                ->latest('id')
                ->paginate(30)
                ->withQueryString()
            : null;

        $counts = $ready
            ? TelegramChannelPost::query()->selectRaw('status, COUNT(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status')->all()
            : [];

        return view('admin.telegram-channel.index', [
            'ready' => $ready,
            'records' => $records,
            'counts' => $counts,
            'filter' => $filter,
            'linkedChatId' => $this->settings->linkedChatId(),
            'channelTitle' => $this->settings->title(),
            'channelUsername' => $this->settings->username(),
            'pending' => $this->settings->pending(),
            'enabled' => $this->settings->enabled(),
            'detectCalendar' => $this->settings->detectCalendar(),
            'categoryId' => $this->settings->categoryId(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'webhook' => $this->webhookStatus(),
            'botConfigured' => trim((string) config('telegram.bot_token', '')) !== '',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'detect_calendar' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
        ]);

        SiteSetting::set(ChannelSettings::ENABLED, $request->boolean('enabled') ? '1' : '0');
        SiteSetting::set(ChannelSettings::DETECT_CALENDAR, $request->boolean('detect_calendar') ? '1' : '0');
        SiteSetting::set(ChannelSettings::CATEGORY_ID, isset($data['category_id']) ? (string) $data['category_id'] : null);

        return back()->with('success', 'Telegram kanal sozlamalari saqlandi.');
    }

    public function link(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'channel' => ['required', 'string', 'max:120'],
        ], [
            'channel.required' => 'Kanal @username yoki havolasini kiriting.',
        ]);

        $result = $this->importer->linkByReference($data['channel']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function acceptPending(): RedirectResponse
    {
        $pending = $this->settings->pending();
        if (! $pending) {
            return back()->with('error', 'Ulashni kutayotgan kanal yo‘q.');
        }

        $result = $this->importer->linkByReference((string) $pending['chat_id']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function unlink(): RedirectResponse
    {
        $this->settings->unlink();
        $this->settings->clearPending();

        return back()->with('success', 'Kanal saytdan uzildi. Saytdagi mavjud yangiliklar o‘chirilmadi.');
    }

    public function refreshWebhook(): RedirectResponse
    {
        $secret = (string) config('telegram.webhook_secret', '');
        $base = rtrim((string) config('app.url'), '/');

        if ($secret === '' || $base === '' || str_contains($base, 'localhost') || str_contains($base, '127.0.0.1')) {
            return back()->with('error', 'Webhook uchun APP_URL (https) va TELEGRAM_WEBHOOK_SECRET sozlangan bo‘lishi kerak.');
        }

        $base = preg_replace('#^http://#', 'https://', $base);
        $result = $this->telegram->setWebhook($base.'/telegram/webhook/'.$secret, $secret);

        return $result !== null
            ? back()->with('success', 'Webhook yangilandi: bot endi kanal postlarini ham qabul qiladi.')
            : back()->with('error', 'Telegram webhookni qabul qilmadi. Bot tokenini va sayt manzilini tekshiring.');
    }

    public function reimport(Request $request, TelegramChannelPost $record): RedirectResponse
    {
        $data = $request->validate([
            'kind' => ['nullable', Rule::in([TelegramChannelPost::KIND_NEWS, TelegramChannelPost::KIND_CALENDAR])],
        ]);

        if (! $this->settings->isLinked($record->chat_id)) {
            return back()->with('error', 'Bu post hozir ulangan kanalga tegishli emas.');
        }

        $this->importer->reimport($record, $data['kind'] ?? null);
        $record->refresh();

        return back()->with(
            $record->status === TelegramChannelPost::STATUS_IMPORTED ? 'success' : 'error',
            $record->status === TelegramChannelPost::STATUS_IMPORTED ? 'Post qayta ishlandi.' : 'Postni qo‘shib bo‘lmadi: '.($record->error ?? 'noma’lum xato')
        );
    }

    public function remove(TelegramChannelPost $record): RedirectResponse
    {
        $this->importer->removeFromSite($record);

        return back()->with('success', 'Post saytdan olib tashlandi (Telegram kanalda qoladi).');
    }

    /** @return array{ok: bool, channel_updates: bool, url: ?string, error: ?string}|null */
    private function webhookStatus(): ?array
    {
        if (trim((string) config('telegram.bot_token', '')) === '') {
            return null;
        }

        $info = $this->telegram->getWebhookInfo();
        if ($info === null) {
            return null;
        }

        $allowed = (array) ($info['allowed_updates'] ?? []);

        return [
            'ok' => filled($info['url'] ?? null),
            // allowed_updates bo'sh bo'lsa Telegram barcha turlarni yuboradi.
            'channel_updates' => $allowed === [] || in_array('channel_post', $allowed, true),
            'url' => isset($info['url']) ? preg_replace('#/telegram/webhook/.+$#', '/telegram/webhook/•••', (string) $info['url']) : null,
            'error' => $info['last_error_message'] ?? null,
        ];
    }
}
