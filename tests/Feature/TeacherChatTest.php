<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TeacherChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        TeacherChatMessage::flushSchemaCache();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
            Role::NAME_EDITOR => ['Muharrir', User::ROLE_HIERARCHY[User::ROLE_EDITOR]],
            Role::NAME_MODERATOR => ['Moderator', User::ROLE_HIERARCHY[User::ROLE_MODERATOR]],
            Role::NAME_TEACHER => ['O‘qituvchi', User::ROLE_HIERARCHY[User::ROLE_TEACHER]],
            Role::NAME_USER => ['Foydalanuvchi', User::ROLE_HIERARCHY[User::ROLE_USER]],
        ] as $name => [$label, $level]) {
            Role::query()->firstOrCreate(
                ['name' => $name],
                ['label' => $label, 'level' => $level, 'is_system' => true]
            );
        }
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

    public function test_teachers_can_send_text_replies_and_voice_messages_and_stream_voice(): void
    {
        $teacher1 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Dilnoza Ustoz']);
        $teacher2 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Sardor Ustoz']);

        // 1. Matnli xabar
        $textRes = $this->actingAs($teacher1)
            ->postJson(route('teacher.chat.store'), [
                'body' => 'Assalomu alaykum hamkasblar, ertaga soat 10:00 da yig‘ilish bor.',
            ])
            ->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message.has_voice', false);

        $firstId = (int) $textRes->json('message.id');

        // 2. Ovozli xabar + javob (reply_to_id)
        $voiceFile = UploadedFile::fake()->create('note.webm', 64, 'audio/webm');
        $voiceRes = $this->actingAs($teacher2)
            ->post(route('teacher.chat.store'), [
                'body' => 'Tushunarli, ovozli izoh qoldirdim',
                'reply_to_id' => $firstId,
                'voice' => $voiceFile,
                'voice_duration' => 14,
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('message.has_voice', true)
            ->assertJsonPath('message.voice_duration', 14)
            ->assertJsonPath('message.reply_to.id', $firstId);

        $voiceMessage = TeacherChatMessage::query()->findOrFail((int) $voiceRes->json('message.id'));
        $this->assertNotNull($voiceMessage->voice_path);
        Storage::disk('local')->assertExists($voiceMessage->voice_path);

        // 3. Boshqa ustoz xabarlar ro'yxatini ko'radi va ovozli xabarni eshita oladi
        $this->actingAs($teacher1)
            ->getJson(route('teacher.chat.messages'))
            ->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.1.has_voice', true);

        $this->actingAs($teacher1)
            ->get(route('teacher.chat.voice', $voiceMessage))
            ->assertOk()
            ->assertHeader('Content-Type', 'audio/webm');

        // 4. Incremental polling (?after=firstId) faqat yangi xabarni qaytaradi
        $this->actingAs($teacher1)
            ->getJson(route('teacher.chat.messages', ['after' => $firstId]))
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.id', $voiceMessage->id);
    }

    public function test_students_editors_and_moderators_cannot_access_teacher_chat_or_voice_files(): void
    {
        $teacher = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Ustoz']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Oquvchi']);
        $editor = $this->makeUser(Role::NAME_EDITOR, ['name' => 'Muharrir']);
        $moderator = $this->makeUser(Role::NAME_MODERATOR, ['name' => 'Moderator']);

        $voiceRes = $this->actingAs($teacher)
            ->post(route('teacher.chat.store'), [
                'voice' => UploadedFile::fake()->create('secret.webm', 32, 'audio/webm'),
                'voice_duration' => 5,
            ], ['Accept' => 'application/json'])
            ->assertCreated();

        $msgId = (int) $voiceRes->json('message.id');

        foreach ([$student, $editor, $moderator] as $blocked) {
            $this->actingAs($blocked)->get(route('teacher.chat.index'))->assertForbidden();
            $this->actingAs($blocked)->getJson(route('teacher.chat.messages'))->assertForbidden();
            $this->actingAs($blocked)->postJson(route('teacher.chat.store'), ['body' => 'Salom'])->assertForbidden();
            $this->actingAs($blocked)->get(route('teacher.chat.voice', $msgId))->assertForbidden();
            $this->actingAs($blocked)->deleteJson(route('teacher.chat.destroy', $msgId))->assertForbidden();
        }

        // Ustoz alohida chat sahifasini ochadi, dashboard esa chat sahifasiga havola beradi
        $this->actingAs($teacher)
            ->get(route('teacher.chat.index'))
            ->assertOk()
            ->assertSee('Ustozlar Chati (Matn va Ovozli xabar)')
            ->assertSee('Ustoz Dashboardiga qaytish');

        $this->actingAs($teacher)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee(route('teacher.chat.index'))
            ->assertDontSee('id="tc-messages-box"', false);
    }

    public function test_delete_permissions_and_voice_file_cleanup_and_validation(): void
    {
        $teacher1 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Ustoz 1']);
        $teacher2 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Ustoz 2']);
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Admin']);

        // Bo'sh xabar rad etiladi
        $this->actingAs($teacher1)
            ->postJson(route('teacher.chat.store'), [])
            ->assertUnprocessable();

        // Audio bo'lmagan fayl rad etiladi
        $badFile = UploadedFile::fake()->createWithContent('evil.php', '<?php echo 1;');
        $this->actingAs($teacher1)
            ->post(route('teacher.chat.store'), ['voice' => $badFile], ['Accept' => 'application/json'])
            ->assertUnprocessable();

        // Teacher1 ovozli xabar yuboradi
        $res = $this->actingAs($teacher1)
            ->post(route('teacher.chat.store'), [
                'voice' => UploadedFile::fake()->create('msg.ogg', 40, 'audio/ogg'),
                'voice_duration' => 8,
            ], ['Accept' => 'application/json'])
            ->assertCreated();

        $msg = TeacherChatMessage::query()->findOrFail((int) $res->json('message.id'));
        $voicePath = $msg->voice_path;
        Storage::disk('local')->assertExists($voicePath);

        // Boshqa ustoz o'chira olmaydi
        $this->actingAs($teacher2)
            ->deleteJson(route('teacher.chat.destroy', $msg))
            ->assertForbidden();

        // Admin o'chira oladi va audio fayl diskdan tozalanadi
        $this->actingAs($admin)
            ->deleteJson(route('teacher.chat.destroy', $msg))
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertDatabaseMissing('teacher_chat_messages', ['id' => $msg->id]);
        Storage::disk('local')->assertMissing($voicePath);
    }
}
