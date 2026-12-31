<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

/** Kim kimni bloklay oladi: chat, izohlar, aloqa xabarlari va foydalanuvchilar bo'limi. */
class BlockingRulesTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    private const BLOCK = ['duration' => '1d', 'reason' => 'Qoidabuzarlik'];

    public function test_nobody_can_block_a_super_admin(): void
    {
        $super = $this->userAs(User::ROLE_SUPER_ADMIN);
        $admin = $this->userAs(User::ROLE_ADMIN);
        $moderator = $this->userAs(User::ROLE_MODERATOR);

        $this->actingAs($moderator)->postJson(route('chat.block', $super), self::BLOCK);
        $this->actingAs($moderator)->postJson(route('chat.user.deactivate', $super), self::BLOCK);
        $this->actingAs($admin)->postJson(route('chat.block', $super), self::BLOCK);
        $this->actingAs($admin)->post(route('user.block', $super), self::BLOCK);
        $this->actingAs($admin)->post(route('admin.comments.block-user', $super), self::BLOCK);
        $this->assertNotBlocked($super);

        $this->actingAs($admin)->delete(route('user.destroy', $super));
        $this->actingAs($admin)->post(route('user.temp-password.generate', $super));
        $this->assertModelExists($super);
        $this->assertSame($super->password, $super->fresh()->password);
    }

    public function test_teacher_cannot_block_or_unblock_accounts_from_chat(): void
    {
        $student = $this->userAs(User::ROLE_USER);
        $blocked = $this->userAs(User::ROLE_USER, ['is_active' => false, 'is_blocked' => true]);

        $this->actingAs($this->userAs(User::ROLE_TEACHER));
        $this->postJson(route('chat.user.deactivate', $student), self::BLOCK)->assertForbidden();
        $this->postJson(route('chat.user.activate', $blocked))->assertForbidden();
        $this->postJson(route('chat.block', $student), self::BLOCK)->assertForbidden();
        $this->assertNotBlocked($student);
        $this->assertTrue((bool) $blocked->fresh()->is_blocked);

        $this->actingAs($this->userAs(User::ROLE_ADMIN));
        $this->postJson(route('chat.user.deactivate', $student), self::BLOCK)->assertOk();
        $this->assertTrue($student->fresh()->isCurrentlyBlocked());
        $this->postJson(route('chat.user.activate', $student))->assertOk();
        $this->assertNotBlocked($student);
    }

    /** Aloqa formasiga istalgan email yozish mumkin: soxta xat orqali rahbarni bloklab bo'lmasin. */
    public function test_blocking_a_contact_message_does_not_block_staff_whose_email_was_typed(): void
    {
        $super = $this->userAs(User::ROLE_SUPER_ADMIN);
        $moderator = $this->userAs(User::ROLE_MODERATOR);

        foreach ([$super, $moderator] as $victim) {
            $message = $this->contactMessage($victim->email);
            $this->actingAs($moderator)->post(route('admin.contact-messages.block', $message), self::BLOCK)->assertSessionHas('success');
            $this->assertTrue($message->fresh()->is_blocked);
            $this->assertNotBlocked($victim);
        }

        $spammer = $this->userAs(User::ROLE_USER);
        $this->actingAs($moderator)->post(route('admin.contact-messages.block', $this->contactMessage($spammer->email)), self::BLOCK);
        $this->assertTrue($spammer->fresh()->isCurrentlyBlocked());
    }

    public function test_contact_inbox_is_for_staff_only(): void
    {
        $message = $this->contactMessage('ota@example.com');

        $this->actingAs($this->userAs(User::ROLE_EDITOR))->get(route('admin.contact-messages.index'))->assertForbidden();

        $this->actingAs($this->userAs(User::ROLE_MODERATOR));
        $this->get(route('admin.contact-messages.index'))->assertOk()->assertSee('ota@example.com');
        $this->get(route('admin.contact-messages.show', $message))->assertOk();
        $this->assertNotNull($message->fresh()->read_at);
        $this->post(route('admin.contact-messages.block', $message));
        $this->post(route('admin.contact-messages.unblock', $message))->assertRedirect();
        $this->assertFalse($message->fresh()->is_blocked);
        $this->delete(route('admin.contact-messages.destroy', $message))->assertRedirect();
        $this->assertModelMissing($message);
    }

    public function test_blocked_user_is_locked_out_until_the_block_ends(): void
    {
        $user = $this->userAs(User::ROLE_USER);
        $this->actingAs($this->userAs(User::ROLE_ADMIN))->post(route('user.block', $user), ['duration' => '1h', 'reason' => 'Spam']);
        $user->refresh();
        $this->assertTrue($user->isCurrentlyBlocked());
        $this->actingAs($user)->postJson(route('chat.send'), ['body' => 'Salom'])->assertForbidden();

        $this->travel(61)->minutes();
        $this->actingAs($user->fresh())->postJson(route('chat.send'), ['body' => 'Salom'])->assertOk();
        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_chat_messages_can_be_removed_only_by_author_or_staff(): void
    {
        $author = $this->userAs(User::ROLE_USER);
        [$own, $other] = [$this->chat($author), $this->chat($author)];

        $this->actingAs($this->userAs(User::ROLE_USER))->deleteJson(route('chat.destroy', $own))->assertForbidden();
        $this->actingAs($author)->deleteJson(route('chat.destroy', $own))->assertOk();
        $this->assertModelMissing($own);

        $this->actingAs($this->userAs(User::ROLE_MODERATOR))->deleteJson(route('chat.clear'))->assertForbidden();
        $this->assertModelExists($other);
        $this->actingAs($this->userAs(User::ROLE_ADMIN))->deleteJson(route('chat.clear'))->assertOk();
        $this->assertSame(0, ChatMessage::query()->count());
    }

    private function assertNotBlocked(User $user): void
    {
        $fresh = $user->fresh();
        $this->assertFalse((bool) $fresh->is_blocked, "{$fresh->email} bloklanib qoldi");
        $this->assertTrue($fresh->is_active);
    }

    private function contactMessage(string $email): ContactMessage
    {
        return ContactMessage::query()->create(['name' => 'Yuboruvchi', 'email' => $email, 'phone' => '+998901234567', 'message' => 'Salom']);
    }

    private function chat(User $author): ChatMessage
    {
        return ChatMessage::query()->create(['user_id' => $author->id, 'body' => 'Salom']);
    }
}
