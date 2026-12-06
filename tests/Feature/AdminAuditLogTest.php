<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\DonationRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake();
        AdminAuditLog::flushSchemaCache();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
            Role::NAME_EDITOR => ['Muharrir', User::ROLE_HIERARCHY[User::ROLE_EDITOR]],
            Role::NAME_MODERATOR => ['Moderator', User::ROLE_HIERARCHY[User::ROLE_MODERATOR]],
            Role::NAME_USER => ['Foydalanuvchi', User::ROLE_HIERARCHY[User::ROLE_USER]],
        ] as $name => [$label, $level]) {
            Role::query()->firstOrCreate(
                ['name' => $name],
                ['label' => $label, 'level' => $level, 'is_system' => true]
            );
        }

        cache()->flush();
    }

    private function makeUser(string $role, array $attrs = []): User
    {
        $roleModel = Role::query()->where('name', $role)->firstOrFail();

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'is_active' => true,
            'is_blocked' => false,
        ], $attrs));
    }

    public function test_admin_ban_and_unban_are_automatically_logged(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Javohir Admin']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Sardor Oquvchi']);

        $this->actingAs($admin)
            ->post(route('user.block', $student), [
                'duration' => '1d',
                'reason' => 'Chatda qoidabuzarlik qildi',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('user.unblock', $student))
            ->assertRedirect();

        $logs = AdminAuditLog::query()->orderBy('id')->get();
        $this->assertCount(2, $logs);

        $blockLog = $logs[0];
        $this->assertSame($admin->id, $blockLog->actor_id);
        $this->assertSame(Role::NAME_ADMIN, $blockLog->actor_role);
        $this->assertSame('user.block', $blockLog->action);
        $this->assertSame('users', $blockLog->category);
        $this->assertSame(AdminAuditLog::SEVERITY_DANGER, $blockLog->severity);
        $this->assertStringContainsString('Sardor Oquvchi', $blockLog->summary);
        $this->assertStringContainsString('blokladi', $blockLog->summary);
        $this->assertSame('Chatda qoidabuzarlik qildi', $blockLog->details['reason'] ?? null);

        $unblockLog = $logs[1];
        $this->assertSame('user.unblock', $unblockLog->action);
        $this->assertSame('users', $unblockLog->category);
        $this->assertSame(AdminAuditLog::SEVERITY_WARNING, $unblockLog->severity);
        $this->assertStringContainsString('blokdan chiqardi', $unblockLog->summary);
    }

    public function test_role_change_captures_old_and_new_role_in_audit_log(): void
    {
        $superAdmin = $this->makeUser(Role::NAME_SUPER_ADMIN, ['name' => 'Shamsiddin Super']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Bekzod Talaba']);
        $moderatorRole = Role::query()->where('name', Role::NAME_MODERATOR)->firstOrFail();

        $this->actingAs($superAdmin)
            ->put(route('user.update', $student), [
                'role_id' => $moderatorRole->id,
            ])
            ->assertRedirect();

        $log = AdminAuditLog::query()->latest('id')->firstOrFail();
        $this->assertSame('user.update', $log->action);
        $this->assertSame('users', $log->category);
        $this->assertSame(AdminAuditLog::SEVERITY_DANGER, $log->severity);
        $this->assertStringContainsString('Bekzod Talaba', $log->summary);
        $this->assertStringContainsString('Moderator', $log->summary);
        $this->assertSame('Foydalanuvchi', $log->details['old_role'] ?? null);
        $this->assertSame('Moderator', $log->details['new_role'] ?? null);
    }

    public function test_exam_creation_is_automatically_logged(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Ustoz Admin']);

        $this->actingAs($admin)
            ->post(route('admin.exams.store'), [
                'title' => 'Matematika Choraklik Testi',
                'duration_minutes' => 45,
                'required_questions' => 10,
                'total_points' => 100,
                'passing_points' => 60,
                'allowed_grades' => ['9-A'],
            ])
            ->assertRedirect();

        $log = AdminAuditLog::query()->latest('id')->firstOrFail();
        $this->assertSame($admin->id, $log->actor_id);
        $this->assertSame('admin.exams.store', $log->action);
        $this->assertSame('exams', $log->category);
        $this->assertStringContainsString('Matematika Choraklik Testi', $log->summary);
    }

    public function test_donation_receipt_review_approve_and_reject_are_logged(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Moliya Admin']);
        $donor1 = $this->makeUser(Role::NAME_USER, ['name' => 'Dilshod Donor']);
        $donor2 = $this->makeUser(Role::NAME_USER, ['name' => 'Malika Donor']);

        $pendingApprove = DonationRequest::query()->create([
            'user_id' => $donor1->id,
            'rank' => 'supporter',
            'duration' => 'monthly',
            'duration_days' => 30,
            'amount' => 25000,
            'destination' => ['card' => '8600 **** **** 1234'],
            'status' => DonationRequest::PENDING,
            'pending_user_id' => $donor1->id,
            'receipt_hash' => hash('sha256', 'receipt-approve-1'),
            'receipt_content' => 'fake-image-bytes-1',
            'receipt_mime' => 'image/png',
            'receipt_size' => 1234,
            'ai_status' => 'completed',
            'ai_result' => ['verified' => true, 'amount' => 25000],
        ]);

        $pendingReject = DonationRequest::query()->create([
            'user_id' => $donor2->id,
            'rank' => 'vip',
            'duration' => 'monthly',
            'duration_days' => 30,
            'amount' => 50000,
            'destination' => ['card' => '8600 **** **** 1234'],
            'status' => DonationRequest::PENDING,
            'pending_user_id' => $donor2->id,
            'receipt_hash' => hash('sha256', 'receipt-reject-2'),
            'receipt_content' => 'fake-image-bytes-2',
            'receipt_mime' => 'image/png',
            'receipt_size' => 1234,
            'ai_status' => 'completed',
            'ai_result' => ['verified' => false, 'amount' => 10000],
        ]);

        $this->actingAs($admin)
            ->post(route('admin.donation-requests.review', $pendingApprove), [
                'decision' => 'approve',
                'bank_confirmed' => '1',
                'confirmed_amount' => 25000,
                'verified_reference' => 'TRX998877',
                'paid_at' => now('Asia/Tashkent')->subMinutes(5)->format('Y-m-d\TH:i'),
                'review_note' => 'Bankda tushum tasdiqlandi',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.donation-requests.review', $pendingReject), [
                'decision' => 'reject',
                'review_note' => 'Chekda summa mos kelmadi',
            ])
            ->assertRedirect();

        $logs = AdminAuditLog::query()->orderBy('id')->get();
        $this->assertCount(2, $logs);

        $this->assertSame('donations', $logs[0]->category);
        $this->assertStringContainsString('Dilshod Donor', $logs[0]->summary);
        $this->assertStringContainsString('TASDIQLADI', $logs[0]->summary);

        $this->assertSame('donations', $logs[1]->category);
        $this->assertSame(AdminAuditLog::SEVERITY_DANGER, $logs[1]->severity);
        $this->assertStringContainsString('Malika Donor', $logs[1]->summary);
        $this->assertStringContainsString('RAD ETDI', $logs[1]->summary);
    }

    public function test_get_requests_and_non_staff_actions_are_not_logged(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Read Only Admin']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Oddiy Talaba']);

        $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('user'))->assertOk();
        $this->actingAs($student)->post(route('user.block', $student), [
            'duration' => '1d',
            'reason' => 'Ruxsatsiz urinish',
        ])->assertForbidden();

        $this->assertDatabaseCount('admin_audit_logs', 0);
    }

    public function test_only_super_admin_can_view_filter_and_prune_audit_logs(): void
    {
        $superAdmin = $this->makeUser(Role::NAME_SUPER_ADMIN, ['name' => 'Bosh Super Admin']);
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Oddiy Admin']);
        $editor = $this->makeUser(Role::NAME_EDITOR, ['name' => 'Muharrir']);
        $moderator = $this->makeUser(Role::NAME_MODERATOR, ['name' => 'Moderator']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Talaba']);

        $recentLog = AdminAuditLog::query()->create([
            'actor_id' => $admin->id,
            'actor_name' => $admin->name,
            'actor_role' => Role::NAME_ADMIN,
            'category' => 'users',
            'action' => 'user.block',
            'method' => 'POST',
            'url' => 'https://81-school.uz/admin/user/99/block',
            'target_type' => 'User',
            'target_id' => $student->id,
            'target_label' => $student->name,
            'summary' => 'Talaba foydalanuvchisini 1 kunga blokladi',
            'severity' => AdminAuditLog::SEVERITY_DANGER,
            'ip_address' => '127.0.0.1',
            'device_type' => 'desktop',
            'status_code' => 302,
            'created_at' => now(),
        ]);

        $oldLog = AdminAuditLog::query()->create([
            'actor_id' => $admin->id,
            'actor_name' => $admin->name,
            'actor_role' => Role::NAME_ADMIN,
            'category' => 'exams',
            'action' => 'admin.exams.store',
            'method' => 'POST',
            'url' => 'https://81-school.uz/admin/exams',
            'summary' => 'Eski imtihon yaratdi',
            'severity' => AdminAuditLog::SEVERITY_INFO,
            'ip_address' => '127.0.0.1',
            'device_type' => 'desktop',
            'status_code' => 302,
        ]);
        AdminAuditLog::query()->whereKey($oldLog->id)->update(['created_at' => now()->subDays(120)]);

        // Oddiy admin, muharrir, moderator va talaba kira olmaydi (403)
        foreach ([$admin, $editor, $moderator, $student] as $unauthorized) {
            $this->actingAs($unauthorized)->get(route('admin.audit-logs.index'))->assertForbidden();
            $this->actingAs($unauthorized)->delete(route('admin.audit-logs.prune'))->assertForbidden();
        }

        // Oddiy admin dashboardida "Oxirgi Admin Harakatlari" ko'rinmaydi
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Oxirgi Admin Harakatlari')
            ->assertDontSee(route('admin.audit-logs.index'));

        // Super admin dashboardida va audit sahifasida hamma harakatlar ko'rinadi
        $this->actingAs($superAdmin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Oxirgi Admin Harakatlari')
            ->assertSee('Talaba foydalanuvchisini 1 kunga blokladi');

        $this->actingAs($superAdmin)
            ->get(route('admin.audit-logs.index', ['category' => 'users', 'actor_id' => $admin->id]))
            ->assertOk()
            ->assertSee('Admin Xatti-Harakatlari (Audit Jurnali)')
            ->assertSee('Talaba foydalanuvchisini 1 kunga blokladi')
            ->assertDontSee('Eski imtihon yaratdi');

        // 90 kundan eski loglarni tozalash
        $this->actingAs($superAdmin)
            ->delete(route('admin.audit-logs.prune'))
            ->assertRedirect();

        $this->assertDatabaseMissing('admin_audit_logs', ['id' => $oldLog->id]);
        $this->assertDatabaseHas('admin_audit_logs', ['id' => $recentLog->id]);
    }
}
