<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\Donations\DonationCheckout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class DonationReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
        Http::fake([]);
        Http::preventStrayRequests();
        $this->travelTo(now()->startOfSecond());
        SiteSetting::set('donation_payments_enabled', '1');
        SiteSetting::set('donation_payment_card', '8600000000001234');
        SiteSetting::set('donation_payment_holder', 'TEST RECIPIENT');
        SiteSetting::set('donation_payment_bank', 'Test Bank');
        config(['donations.ai_key' => 'test-only-key', 'donations.ai_model' => 'gemini-test']);
    }

    private function user(string $role = 'user'): User
    {
        $role = Role::firstOrCreate(['name' => $role], ['level' => 1]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function quote(User $user, string $rank = 'supporter', string $duration = '1month'): string
    {
        $checkout = app(DonationCheckout::class);

        return $checkout->quote($user, $rank, $duration, $checkout->destination());
    }

    private function submission(?User $user = null, array $attributes = []): DonationRequest
    {
        $user ??= $this->user();

        return DonationRequest::create(array_merge([
            'user_id' => $user->id, 'pending_user_id' => $user->id,
            'rank' => 'supporter', 'duration' => '1month', 'duration_days' => 30, 'amount' => 15000,
            'destination' => ['holder' => 'TEST RECIPIENT', 'last4' => '1234', 'bank' => 'Test Bank'],
            'receipt_hash' => hash('sha256', Str::uuid()), 'receipt_content' => base64_encode('private receipt'),
            'receipt_mime' => 'image/png', 'receipt_size' => 15,
            'ai_status' => 'completed', 'ai_result' => $this->extraction(),
            'risk_score' => 0, 'risk_reasons' => [], 'ai_analyzed_at' => now(),
        ], $attributes));
    }

    private function approval(array $overrides = []): array
    {
        return array_merge([
            'decision' => 'approve', 'confirmed_amount' => 15000,
            'verified_reference' => 'BANK-REF-123456', 'bank_confirmed' => '1',
            'paid_at' => now()->timezone('Asia/Tashkent')->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    private function extraction(array $overrides = []): array
    {
        return array_merge([
            'amount' => 15000, 'currency' => 'UZS', 'recipient_name' => 'TEST RECIPIENT',
            'recipient_card_last4' => '1234', 'paid_at' => now()->toIso8601String(),
            'transaction_reference' => 'BANK-REF-123456', 'transfer_status' => 'success', 'confidence' => 0.98,
        ], $overrides);
    }

    private function fakeAnalysis(array $result): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => json_encode($result)]]]]],
        ])]);
    }

    public function test_receipt_upload_uses_signed_price_and_private_encrypted_storage(): void
    {
        $this->fakeAnalysis($this->extraction());
        $user = $this->user();
        $token = $this->quote($user);
        // A paid quote stays valid after an admin changes prices and payee.
        SiteSetting::set('donation_supporter_price', '19000');
        SiteSetting::set('donation_payment_card', '8600000000005678');
        SiteSetting::set('donation_receipt_ai_enabled', '0');
        $file = UploadedFile::fake()->image('receipt.png', 100, 80);
        $bytes = file_get_contents($file->getRealPath());
        $this->actingAs($user)->post(route('donation.requests.store'), [
            'quote' => $token, 'receipt' => $file, 'amount' => 1, 'status' => 'approved',
            'ai_consent' => '0', 'ai_status' => 'not_requested',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $submission = DonationRequest::firstOrFail();
        $this->assertSame(15000, $submission->amount);
        $this->assertSame('1234', $submission->destination['last4']);
        $this->assertArrayNotHasKey('card', $submission->destination);
        $this->assertSame('pending', $submission->status);
        $this->assertSame('completed', $submission->ai_status);
        $this->assertSame(15000, $submission->ai_result['amount']);
        $this->assertNull($user->fresh()->donation_rank);
        $this->assertSame(base64_encode($bytes), $submission->receipt_content);
        $this->assertNotSame($submission->receipt_content, DB::table('donation_requests')->value('receipt_content'));
        $this->get(route('donation.requests.receipt', $submission))->assertOk()->assertContent($bytes)
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', $this->get(route('donation.requests.show', $submission))->assertOk()->headers->get('Cache-Control'));
        Http::assertSentCount(1);
    }

    public function test_receipts_and_details_are_not_visible_to_other_users_or_guests(): void
    {
        $submission = $this->submission();
        $this->getJson(route('donation.requests.receipt', $submission))->assertUnauthorized();
        $this->actingAs($this->user())->get(route('donation.requests.receipt', $submission))->assertNotFound();
        $this->get(route('donation.requests.show', $submission))->assertNotFound();
        $this->get(route('admin.donation-requests.show', $submission))->assertForbidden();
        $this->actingAs($this->user('admin'))->get(route('donation.requests.receipt', $submission))->assertOk();
        $this->get(route('admin.donation-requests.show', $submission))->assertOk();
    }

    public function test_tampered_foreign_and_expired_quotes_are_rejected(): void
    {
        $user = $this->user();
        $foreign = $this->quote($this->user());
        $expired = $this->quote($user);
        $this->travel(25)->hours();
        foreach (['tampered', $foreign, $expired] as $token) {
            $this->actingAs($user)->post(route('donation.requests.store'), [
                'quote' => $token, 'receipt' => UploadedFile::fake()->image('receipt.png'),
            ])->assertSessionHasErrors('quote');
        }
        $this->assertDatabaseCount('donation_requests', 0);
    }

    public function test_checkout_retry_displays_the_original_payee_and_price_but_replaces_invalid_quotes(): void
    {
        $user = $this->user();
        $token = $this->quote($user);
        SiteSetting::set('donation_supporter_price', '19000');
        SiteSetting::set('donation_payment_card', '8600000000005678');
        $this->actingAs($user)->withSession(['_old_input' => ['quote' => $token]])
            ->get(route('donation.checkout', 'supporter'))->assertOk()
            ->assertViewHas('quote', $token)->assertViewHas('totalPrice', 15000)
            ->assertViewHas('destination', fn ($value) => $value['last4'] === '1234');

        $this->travel(25)->hours();
        $this->withSession(['_old_input' => ['quote' => $token]])
            ->get(route('donation.checkout', 'supporter'))->assertOk()
            ->assertViewHas('quote', fn ($value) => is_string($value) && $value !== $token)
            ->assertViewHas('totalPrice', 19000)
            ->assertViewHas('destination', fn ($value) => $value['last4'] === '5678');
    }

    public function test_only_supported_mime_types_and_bounded_files_are_accepted(): void
    {
        $this->fakeAnalysis($this->extraction());
        $user = $this->user();
        foreach ([
            UploadedFile::fake()->createWithContent('receipt.png', '<html>not a receipt</html>')->mimeType('text/html'),
            UploadedFile::fake()->image('huge.png')->size(5121),
        ] as $file) {
            $this->actingAs($user)->post(route('donation.requests.store'), ['quote' => $this->quote($user), 'receipt' => $file])
                ->assertSessionHasErrors('receipt');
        }
        $this->assertDatabaseCount('donation_requests', 0);
        $this->post(route('donation.requests.store'), [
            'quote' => $this->quote($user), 'receipt' => UploadedFile::fake()->createWithContent('receipt.pdf', "%PDF-1.7\n test receipt\n%%EOF"),
        ])->assertSessionHasNoErrors();
        $this->get(route('donation.requests.receipt', DonationRequest::firstOrFail()))
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename="receipt-1.pdf"');
    }

    public function test_duplicate_files_and_multiple_pending_requests_are_blocked(): void
    {
        $this->fakeAnalysis($this->extraction());
        $user = $this->user();
        $file = UploadedFile::fake()->image('receipt.png', 100, 80);
        $bytes = file_get_contents($file->getRealPath());
        $this->actingAs($user)->post(route('donation.requests.store'), ['quote' => $this->quote($user), 'receipt' => $file])
            ->assertSessionHasNoErrors();
        $other = $this->user();
        $this->actingAs($other)->post(route('donation.requests.store'), [
            'quote' => $this->quote($other), 'receipt' => UploadedFile::fake()->createWithContent('renamed.png', $bytes),
        ])->assertSessionHasErrors('receipt');
        $this->actingAs($user)->post(route('donation.requests.store'), [
            'quote' => $this->quote($user), 'receipt' => UploadedFile::fake()->image('different.png', 90, 70),
        ])->assertSessionHasErrors('receipt');
        $this->get(route('donation.checkout', 'supporter'))->assertRedirect(route('donation.requests.show', DonationRequest::firstOrFail()));
        $this->assertDatabaseCount('donation_requests', 1);
    }

    public function test_approval_grants_once_without_telegram_and_prevents_reusing_bank_reference(): void
    {
        $user = $this->user();
        $user->update(['telegram_chat_id' => '123456']);
        $submission = $this->submission($user, ['duration' => '3months', 'duration_days' => 90]);
        $admin = $this->user('admin');
        $this->actingAs($admin)->post(route('admin.donation-requests.review', $submission), $this->approval())
            ->assertSessionHasNoErrors();
        $this->assertSame('approved', $submission->fresh()->status);
        $this->assertNull($submission->fresh()->pending_user_id);
        $this->assertSame($admin->id, $submission->fresh()->reviewed_by);
        $this->assertSame('supporter', $user->fresh()->donation_rank);
        $this->assertEquals(now()->addDays(90), $user->fresh()->donation_rank_expires_at);
        $expiry = $user->fresh()->donation_rank_expires_at;
        $this->post(route('admin.donation-requests.review', $submission), $this->approval())->assertSessionHasErrors('decision');
        $this->assertEquals($expiry, $user->fresh()->donation_rank_expires_at);
        $second = $this->submission();
        $this->post(route('admin.donation-requests.review', $second), $this->approval(['verified_reference' => 'bank ref 123456']))
            ->assertSessionHasErrors('verified_reference');
        $this->assertSame('pending', $second->fresh()->status);
        $this->assertDatabaseCount('donations', 1);
        $this->assertSame(15000, $user->fresh()->total_donated);
        Http::assertNothingSent();
    }

    public function test_approval_requires_authorized_independent_admin_and_bank_evidence(): void
    {
        $admin = $this->user('admin');
        $submission = $this->submission($admin);
        $this->actingAs($this->user())->post(route('admin.donation-requests.review', $submission), $this->approval())->assertForbidden();
        $this->actingAs($admin)->post(route('admin.donation-requests.review', $submission), $this->approval())->assertForbidden();
        $this->actingAs($this->user('super_admin'))->post(route('admin.donation-requests.review', $submission), ['decision' => 'approve'])
            ->assertSessionHasErrors(['bank_confirmed', 'confirmed_amount', 'paid_at', 'verified_reference']);
        $this->post(route('admin.donation-requests.review', $submission), $this->approval(['confirmed_amount' => 1]))
            ->assertSessionHasErrors('confirmed_amount');
        $this->post(route('admin.donation-requests.review', $submission), $this->approval(['paid_at' => now()->addDay()->format('Y-m-d\TH:i')]))
            ->assertSessionHasErrors('paid_at');
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_rejection_needs_reason_and_allows_a_new_request_without_granting_perks(): void
    {
        $submission = $this->submission();
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.review', $submission), ['decision' => 'reject'])
            ->assertSessionHasErrors('review_note');
        $this->post(route('admin.donation-requests.review', $submission), ['decision' => 'reject', 'review_note' => 'Chekda oluvchi ko‘rinmayapti.'])
            ->assertSessionHasNoErrors();
        $this->assertSame('rejected', $submission->fresh()->status);
        $this->assertNull($submission->fresh()->pending_user_id);
        $this->assertNull($submission->user->fresh()->donation_rank);
        $this->assertDatabaseCount('donations', 0);
        $this->actingAs($submission->user)->get(route('donation.checkout', 'supporter'))->assertOk();
    }

    public function test_lower_rank_cannot_extend_vip_and_same_rank_renewal_preserves_remaining_time(): void
    {
        $user = $this->user();
        $user->update(['donation_rank' => 'vip', 'donation_rank_expires_at' => now()->addDays(10)]);
        $this->actingAs($user)->get(route('donation.checkout', 'supporter'))->assertRedirect(route('donation.index'));
        $submission = $this->submission($user);
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.review', $submission), $this->approval())
            ->assertSessionHasErrors('rank');
        $submission->update(['rank' => 'vip']);
        $this->post(route('admin.donation-requests.review', $submission), $this->approval())->assertSessionHasNoErrors();
        $this->assertEquals(now()->addDays(40), $user->fresh()->donation_rank_expires_at);
    }

    public function test_upgrade_starts_new_duration_on_approval_date(): void
    {
        $user = $this->user();
        $user->update(['donation_rank' => 'supporter', 'donation_rank_expires_at' => now()->addDays(100)]);
        $submission = $this->submission($user, ['rank' => 'vip']);
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.review', $submission), $this->approval())
            ->assertSessionHasNoErrors();
        $this->assertEquals(now()->addDays(30), $user->fresh()->donation_rank_expires_at);
    }

    public function test_ai_extracts_fields_and_scores_mismatches_without_granting_access(): void
    {
        $submission = $this->submission(null, ['ai_consent' => true]);
        $this->fakeAnalysis($this->extraction(['amount' => 1000, 'recipient_card_last4' => '9999']));
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.analyze', $submission))->assertSessionHasNoErrors();
        $submission->refresh();
        $this->assertSame('completed', $submission->ai_status);
        $this->assertSame(100, $submission->risk_score);
        $this->assertCount(2, $submission->risk_reasons);
        $this->assertSame('pending', $submission->status);
        $this->assertNull($submission->user->fresh()->donation_rank);
        $this->assertDatabaseCount('donations', 0);
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-only-key')
            && $request['contents'][0]['parts'][1]['inlineData']['mimeType'] === 'image/png'
            && ! str_contains(json_encode($request->data()), '8600000000001234'));
        $this->get(route('admin.donation-requests.show', $submission))->assertOk()->assertSee('9999');
    }

    public function test_ai_failure_blocks_review_until_a_successful_retry(): void
    {
        $submission = $this->submission(null, ['ai_status' => 'ready', 'ai_result' => null]);
        $this->actingAs($this->user('admin'));
        config(['donations.ai_key' => null]);
        $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHas('error');
        Http::assertNothingSent();
        config(['donations.ai_key' => 'test-only-key']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['candidates' => [['content' => ['parts' => [['text' => 'not JSON']]]]]])
            ->push(['candidates' => [['content' => ['parts' => [['text' => json_encode($this->extraction())]]]]]])]);
        $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHas('error');
        $this->assertSame('failed', $submission->fresh()->ai_status);
        $this->assertNull($submission->fresh()->risk_score);
        $this->post(route('admin.donation-requests.review', $submission), $this->approval())->assertSessionHasErrors('ai');
        $this->assertSame('pending', $submission->fresh()->status);
        $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHasNoErrors();
        $this->post(route('admin.donation-requests.review', $submission), $this->approval())->assertSessionHasNoErrors();
        $this->assertSame('approved', $submission->fresh()->status);
    }

    public function test_an_automatic_ai_outage_preserves_the_uploaded_receipt_and_requires_retry(): void
    {
        $user = $this->user();
        $token = $this->quote($user);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => ['status' => 'UNAVAILABLE']], 503)]);
        $this->actingAs($user)->post(route('donation.requests.store'), [
            'quote' => $token, 'receipt' => UploadedFile::fake()->image('outage.png'),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $submission = DonationRequest::firstOrFail();
        $this->assertSame('pending', $submission->status);
        $this->assertSame('failed', $submission->ai_status);
        $this->assertNotEmpty($submission->receipt_content);
        $this->assertNull($submission->risk_score);
        Http::assertSentCount(1);
        $this->actingAs($this->user('admin'))->get(route('admin.donation-requests.show', $submission))
            ->assertOk()->assertSee('AI tekshiruvi tugashi kutilmoqda.')
            ->assertDontSee('name="decision"', false);
        $this->post(route('admin.donation-requests.review', $submission), $this->approval())->assertSessionHasErrors('ai');
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_admin_cannot_bypass_ai_by_posting_a_decision_directly(): void
    {
        $submission = $this->submission();
        $this->actingAs($this->user('admin'));
        foreach (['not_requested', 'ready', 'analyzing', 'failed', 'completed'] as $state) {
            $submission->update(['ai_status' => $state, 'ai_result' => $state === 'completed' ? null : $this->extraction()]);
            $this->post(route('admin.donation-requests.review', $submission), $this->approval(['ai_status' => 'completed']))
                ->assertSessionHasErrors('ai');
            $this->post(route('admin.donation-requests.review', $submission), [
                'decision' => 'reject', 'review_note' => 'AI tekshiruvini chetlab o‘tish sinovi.',
            ])->assertSessionHasErrors('ai');
            $this->assertSame('pending', $submission->fresh()->status);
        }
        $this->assertDatabaseCount('donations', 0);
        Http::assertNothingSent();
    }

    public function test_missing_ai_credentials_stop_new_payments_but_keep_receipts_for_existing_quotes(): void
    {
        $user = $this->user();
        $token = $this->quote($user);
        config(['donations.ai_key' => null]);
        $this->actingAs($user)->get(route('donation.checkout', 'supporter'))->assertOk()
            ->assertDontSee('id="receipt"', false)->assertDontSee('8600 0000 0000 1234');
        $this->post(route('donation.requests.store'), [
            'quote' => $token, 'receipt' => UploadedFile::fake()->image('already-paid.png'),
        ])->assertSessionHasNoErrors();
        $this->assertSame('failed', DonationRequest::firstOrFail()->ai_status);
        $this->assertDatabaseCount('donation_requests', 1);
        $this->assertDatabaseCount('donations', 0);
        Http::assertNothingSent();
    }

    public function test_matching_ai_result_is_encrypted_and_never_approves_the_request(): void
    {
        $submission = $this->submission(null, ['ai_consent' => false]);
        $this->fakeAnalysis($this->extraction());
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.analyze', $submission))
            ->assertSessionHasNoErrors();
        $submission->refresh();
        $this->assertSame('completed', $submission->ai_status);
        $this->assertSame(0, $submission->risk_score);
        $this->assertSame('TEST RECIPIENT', $submission->ai_result['recipient_name']);
        $this->assertStringNotContainsString('TEST RECIPIENT', DB::table('donation_requests')->where('id', $submission->id)->value('ai_result'));
        $this->assertSame('pending', $submission->status);
        $this->assertNull($submission->user->fresh()->donation_rank);
        $this->assertDatabaseCount('donations', 0);

        $submission->update(['ai_status' => 'analyzing', 'ai_started_at' => now()]);
        $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHasErrors('ai');
        Http::assertSentCount(1);
    }

    public function test_ai_service_outage_and_invalid_time_zone_allow_a_later_retry(): void
    {
        $submission = $this->submission(null, ['ai_consent' => true]);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['error' => ['status' => 'UNAVAILABLE']], 503)
            ->push(['candidates' => [['content' => ['parts' => [['text' => json_encode($this->extraction(['paid_at' => '2026-12-02 12:00']))]]]]]])
            ->push(['candidates' => [['content' => ['parts' => [['text' => json_encode($this->extraction())]]]]]])]);
        $this->actingAs($this->user('admin'));
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHas('error');
            $this->assertSame('failed', $submission->fresh()->ai_status);
            $this->assertNull($submission->fresh()->risk_score);
            $this->assertSame('pending', $submission->fresh()->status);
        }
        $this->post(route('admin.donation-requests.analyze', $submission))->assertSessionHasNoErrors();
        $this->assertSame('completed', $submission->fresh()->ai_status);
        $this->assertSame(0, $submission->fresh()->risk_score);
        $this->assertDatabaseCount('donations', 0);
        Http::assertSentCount(3);
    }

    public function test_ai_flags_duplicate_transaction_references_and_escapes_untrusted_text(): void
    {
        $this->submission(null, ['verified_reference_hash' => DonationRequest::referenceHash('BANK-REF-123456')]);
        $submission = $this->submission(null, ['ai_consent' => true]);
        $this->fakeAnalysis($this->extraction(['recipient_name' => '<script>alert(123)</script>']));
        $this->actingAs($this->user('admin'))->post(route('admin.donation-requests.analyze', $submission))->assertSessionHasNoErrors();
        $this->assertSame(100, $submission->fresh()->risk_score);
        $this->get(route('admin.donation-requests.show', $submission))->assertOk()
            ->assertDontSee('<script>alert(123)</script>', false)
            ->assertSee('&lt;script&gt;alert(123)&lt;/script&gt;', false);
    }

    public function test_new_pages_render_and_key_endpoints_are_retired(): void
    {
        $user = $this->user();
        foreach (['uz', 'ru', 'en'] as $locale) {
            $this->withSession(['locale' => $locale])->get(route('donation.index'))->assertOk()
                ->assertDontSee('t.me/NgLord_404', false)->assertDontSee('/donation/activate', false);
            $this->actingAs($user)->get(route('donation.checkout', 'supporter'))->assertOk()->assertSee('TEST RECIPIENT')
                ->assertSee('Google Gemini')->assertDontSee('name="ai_consent"', false);
            $this->get(route('donation.requests.index'))->assertOk();
        }
        SiteSetting::set('donation_payments_enabled', '0');
        $this->get(route('donation.checkout', 'supporter'))->assertOk()->assertDontSee('id="receipt"', false);
        $this->get('/donation/activate')->assertRedirect('/donation');
        $this->post('/donation/activate', ['code' => 'ANY-OLD-KEY'])->assertStatus(405);
        $this->actingAs($this->user('admin'))->post('/admin/activation-keys', ['rank' => 'vip'])->assertStatus(405);
        $this->get(route('admin.donation-requests.index'))->assertOk();
        $this->actingAs($this->user('super_admin'))->get(route('admin.donation-settings'))->assertOk()->assertSee('donation_payment_card');
    }
}
