<?php

namespace Tests\Feature;

use App\Models\DonationRequest;
use App\Models\FeatureRequest;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\Donations\DonationCheckout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class TelegramEventNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
        config([
            'telegram.bot_token' => 'test-bot-token',
            'telegram.admin_chat_id' => '',
            'services.turnstile.secret_key' => null,
            'services.turnstile.site_key' => null,
        ]);
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]]),
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode([
                    'amount' => 15000, 'currency' => 'UZS', 'recipient_name' => 'TEST RECIPIENT',
                    'recipient_card_last4' => '1234', 'paid_at' => now()->toIso8601String(),
                    'transaction_reference' => 'REF-'.Str::random(6), 'transfer_status' => 'success', 'confidence' => 0.95,
                ])]]]]],
            ]),
        ]);
    }

    private function person(string $role, ?int $chatId = null, array $attributes = []): User
    {
        $roleModel = Role::query()->firstOrCreate(
            ['name' => $role],
            ['label' => ucfirst($role), 'level' => collect(Role::DEFAULT_ROLES)->firstWhere('name', $role)['level'] ?? 1]
        );

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'telegram_chat_id' => $chatId,
            'is_active' => true,
        ], $attributes));
    }

    /** @return list<string> Telegram'ga shu chatga yuborilgan matnlar */
    private function messagesTo(int $chatId): array
    {
        return Http::recorded()
            ->filter(fn ($pair) => str_contains($pair[0]->url(), '/sendMessage') && (int) ($pair[0]['chat_id'] ?? 0) === $chatId)
            ->map(fn ($pair) => (string) $pair[0]['text'])
            ->values()
            ->all();
    }

    private function assertGot(int $chatId, string $needle): void
    {
        $messages = $this->messagesTo($chatId);
        $this->assertNotEmpty(
            array_filter($messages, fn ($m) => str_contains($m, $needle)),
            "Chat {$chatId} «{$needle}» xabarini olmadi. Olingan: ".json_encode($messages, JSON_UNESCAPED_UNICODE)
        );
    }

    public function test_new_contact_message_goes_to_inbox_staff_only_and_is_escaped(): void
    {
        $this->person(User::ROLE_ADMIN, 1001);
        $this->person(User::ROLE_MODERATOR, 1002);
        $this->person(User::ROLE_EDITOR, 1003);
        $this->person(User::ROLE_ADMIN); // Telegrami ulanmagan

        $this->post(route('contact.store'), [
            'name' => 'Ali & Vali <b>aka</b>',
            'email' => 'ali@example.com',
            'phone' => '+998901234567',
            'message' => 'Saytda <script>xato</script> bor',
        ])->assertSessionHasNoErrors();

        $this->assertGot(1001, 'Yangi murojaat');
        $this->assertGot(1002, 'Yangi murojaat');
        $this->assertSame([], $this->messagesTo(1003));
        // HTML formatida yuboriladi: maxsus belgilar ekranlanadi, teglar xabarni buzmaydi.
        $this->assertGot(1001, 'Ali &amp; Vali');
        foreach ($this->messagesTo(1001) as $message) {
            $this->assertStringNotContainsString('<script>', $message);
            $this->assertStringNotContainsString('<b>aka</b>', $message);
        }
    }

    public function test_new_feature_request_notifies_admins_and_status_change_notifies_author(): void
    {
        $admin = $this->person(User::ROLE_ADMIN, 2001);
        $author = $this->person(User::ROLE_USER, 2002);

        $this->actingAs($author)->post(route('feature-requests.store'), [
            'title' => 'Tungi rejim',
            'description' => 'Iltimos qo\'shing',
        ])->assertSessionHasNoErrors();

        $this->assertGot(2001, 'Yangi taklif');
        $this->assertGot(2001, 'Tungi rejim');

        $feature = FeatureRequest::query()->firstOrFail();
        $this->actingAs($admin)->post(route('feature-requests.status', $feature), [
            'status' => FeatureRequest::STATUS_PLANNED,
            'admin_note' => 'Keyingi oyda',
        ]);

        $this->assertGot(2002, 'rejaga kiritildi');
        $this->assertGot(2002, 'Keyingi oyda');
    }

    private function enablePayments(): void
    {
        SiteSetting::set('donation_payments_enabled', '1');
        SiteSetting::set('donation_payment_card', '8600000000001234');
        SiteSetting::set('donation_payment_holder', 'TEST RECIPIENT');
        SiteSetting::set('donation_payment_bank', 'Test Bank');
        config(['donations.ai_key' => 'test-only-key', 'donations.ai_model' => 'gemini-test']);
    }

    public function test_receipt_upload_notifies_admins_and_confirms_to_user(): void
    {
        $this->enablePayments();
        $this->person(User::ROLE_SUPER_ADMIN, 3001);
        $this->person(User::ROLE_MODERATOR, 3003); // moderator donatlarni ko'rmaydi
        $user = $this->person(User::ROLE_USER, 3002, ['name' => 'Donor Bola']);

        $checkout = app(DonationCheckout::class);
        $quote = $checkout->quote($user, 'supporter', '1month', $checkout->destination());

        $this->actingAs($user)->post(route('donation.requests.store'), [
            'quote' => $quote,
            'receipt' => UploadedFile::fake()->image('chek.png', 100, 80),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertGot(3001, 'Yangi donat cheki');
        $this->assertGot(3001, 'Donor Bola');
        $this->assertGot(3001, '15 000 so\'m');
        $this->assertGot(3002, 'Chekingiz qabul qilindi');
        $this->assertSame([], $this->messagesTo(3003));
    }

    private function pendingSubmission(User $user): DonationRequest
    {
        return DonationRequest::create([
            'user_id' => $user->id, 'pending_user_id' => $user->id,
            'rank' => 'supporter', 'duration' => '1month', 'duration_days' => 30, 'amount' => 15000,
            'destination' => ['holder' => 'TEST RECIPIENT', 'last4' => '1234', 'bank' => 'Test Bank'],
            'receipt_hash' => hash('sha256', Str::uuid()), 'receipt_content' => base64_encode('chek'),
            'receipt_mime' => 'image/png', 'receipt_size' => 4,
            'ai_status' => 'completed', 'ai_result' => ['amount' => 15000, 'transfer_status' => 'success', 'confidence' => 0.9],
            'risk_score' => 0, 'risk_reasons' => [], 'ai_analyzed_at' => now(),
        ]);
    }

    public function test_approval_tells_user_and_other_admins_but_not_reviewer(): void
    {
        $reviewer = $this->person(User::ROLE_ADMIN, 4001, ['name' => 'Admin Bir']);
        $this->person(User::ROLE_SUPER_ADMIN, 4002);
        $user = $this->person(User::ROLE_USER, 4003);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($reviewer)->post(route('admin.donation-requests.review', $submission), [
            'decision' => 'approve', 'confirmed_amount' => 15000, 'verified_reference' => 'BANK-REF-777',
            'bank_confirmed' => '1', 'paid_at' => now()->timezone('Asia/Tashkent')->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();

        $this->assertGot(4003, 'Donatingiz tasdiqlandi');
        $this->assertGot(4002, 'Admin Bir');
        $this->assertGot(4002, 'tasdiqladi');
        $this->assertSame([], $this->messagesTo(4001));
        // Faollashtirishning eski tabrik xabari bilan takrorlanmasin — foydalanuvchiga bitta xabar.
        $this->assertCount(1, $this->messagesTo(4003));
    }

    public function test_rejection_sends_reason_to_user(): void
    {
        $reviewer = $this->person(User::ROLE_ADMIN, 5001);
        $user = $this->person(User::ROLE_USER, 5002);
        $submission = $this->pendingSubmission($user);

        $this->actingAs($reviewer)->post(route('admin.donation-requests.review', $submission), [
            'decision' => 'reject', 'review_note' => 'Chekdagi summa mos kelmadi',
        ])->assertSessionHasNoErrors();

        $this->assertGot(5002, 'rad etildi');
        $this->assertGot(5002, 'Chekdagi summa mos kelmadi');
    }

    public function test_telegram_outage_never_breaks_the_page(): void
    {
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => false], 500)]);
        $this->person(User::ROLE_ADMIN, 6001);

        $this->post(route('contact.store'), [
            'name' => 'Vali', 'email' => 'vali@example.com', 'phone' => '+998901112233', 'message' => 'Salom',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['email' => 'vali@example.com']);
    }

    public function test_nothing_is_sent_when_bot_is_not_configured(): void
    {
        config(['telegram.bot_token' => '']);
        $this->person(User::ROLE_ADMIN, 7001);

        $this->post(route('contact.store'), [
            'name' => 'Vali', 'email' => 'vali@example.com', 'phone' => '+998901112233', 'message' => 'Salom',
        ]);

        Http::assertNotSent(fn (HttpRequest $request) => str_contains($request->url(), 'api.telegram.org'));
    }
}
