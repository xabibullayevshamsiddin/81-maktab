<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\TeacherComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class CommentsAndLikesTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.turnstile.secret_key' => null, 'services.turnstile.site_key' => null]);
    }

    public static function pages(): array
    {
        return ['yangilik' => ['post'], 'ustoz' => ['teacher']];
    }

    #[DataProvider('pages')]
    public function test_writing_comments_and_replies(string $type): void
    {
        $page = $this->page($type);
        $store = route("{$type}.comments.store", $page);

        $this->postJson($store, ['body' => 'Mehmon'])->assertUnauthorized();
        $this->actingAs($this->userAs(User::ROLE_USER, ['is_active' => false]))->postJson($store, ['body' => 'Bloklangan'])->assertForbidden();
        $this->assertSame(0, $this->comments($page)->count());

        $this->actingAs($this->userAs(User::ROLE_USER));
        $this->postJson($store, ['body' => str_repeat('a', 101)])->assertJsonValidationErrors('body');
        $this->postJson($store, ['body' => 'Zo‘r <script>alert(1)</script>'])->assertOk();
        $comment = $this->comments($page)->firstOrFail();
        $this->assertStringNotContainsString('<script', $comment->body);

        for ($i = 1; $i <= 4; $i++) {
            $this->postJson($store, ['body' => "Javob {$i}", 'parent_id' => $comment->id])->assertOk();
        }
        $this->postJson($store, ['body' => 'Beshinchi', 'parent_id' => $comment->id])->assertStatus(422);

        // Boshqa sahifadagi izohga javob yozib bo'lmaydi.
        $this->postJson(route("{$type}.comments.store", $this->page($type, 'boshqa')), ['body' => 'Javob', 'parent_id' => $comment->id])->assertNotFound();
    }

    #[DataProvider('pages')]
    public function test_only_author_or_staff_can_edit_and_delete(string $type): void
    {
        $author = $this->userAs(User::ROLE_USER);
        $comment = $this->comment($type, $author);

        $this->actingAs($this->userAs(User::ROLE_USER));
        $this->putJson($this->commentUrl($type, 'update', $comment), ['body' => 'Buzildi'])->assertForbidden();
        $this->deleteJson($this->commentUrl($type, 'destroy', $comment))->assertForbidden();

        $this->actingAs($author)->putJson($this->commentUrl($type, 'update', $comment), ['body' => 'Tuzatildi'])->assertOk();
        $this->assertSame('Tuzatildi', $comment->fresh()->body);

        $moderator = $this->userAs(User::ROLE_MODERATOR);
        $adminComment = $this->comment($type, $this->userAs(User::ROLE_ADMIN));
        $this->actingAs($moderator)->deleteJson($this->commentUrl($type, 'destroy', $adminComment))->assertForbidden();
        $this->actingAs($moderator)->deleteJson($this->commentUrl($type, 'destroy', $comment))->assertOk();
        $this->assertModelMissing($comment);
        $this->assertModelExists($adminComment);
    }

    #[DataProvider('pages')]
    public function test_like_is_one_per_person_and_can_be_taken_back(string $type): void
    {
        $page = $this->page($type);
        $comment = $this->comment($type, $this->userAs(User::ROLE_USER), $page);

        foreach ([route("{$type}.like", $page), $this->commentUrl($type, 'like', $comment)] as $url) {
            auth()->logout();
            $this->assertContains($this->postJson($url)->status(), [401, 403]);
            $this->actingAs($this->userAs(User::ROLE_USER))->postJson($url)->assertOk()->assertJson(['liked' => true, 'likes_count' => 1]);
            $this->actingAs($this->userAs(User::ROLE_USER))->postJson($url)->assertJson(['liked' => true, 'likes_count' => 2]);
            $this->postJson($url)->assertJson(['liked' => false, 'likes_count' => 1]);
        }
    }

    #[DataProvider('pages')]
    public function test_moderation_panel(string $type): void
    {
        $comment = $this->comment($type, $this->userAs(User::ROLE_USER));
        $protected = $this->comment($type, $this->userAs(User::ROLE_SUPER_ADMIN));

        $this->actingAs($this->userAs(User::ROLE_MODERATOR));
        $this->get(route('admin.comments.index', ['type' => $type]))->assertOk()->assertSee($comment->body);
        $this->get(route('admin.comments.edit', [$type, $comment->id]))->assertOk();
        $this->put(route('admin.comments.update', [$type, $comment->id]), ['body' => 'Moderator tuzatdi'])->assertRedirect();
        $this->assertSame('Moderator tuzatdi', $comment->fresh()->body);
        $this->put(route('admin.comments.update', [$type, $protected->id]), ['body' => 'x'])->assertForbidden();
        $this->delete(route('admin.comments.destroy', [$type, $protected->id]))->assertForbidden();
        $this->delete(route('admin.comments.destroy', [$type, $comment->id]))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    private function page(string $type, string $slug = 'sinov'): Post|Teacher
    {
        return $type === 'post'
            ? Post::query()->create(['title' => $slug, 'slug' => $slug, 'short_content' => 'q', 'content' => 'm'])
            : Teacher::query()->create(['full_name' => $slug, 'slug' => $slug, 'subject' => 'Fizika', 'is_active' => true]);
    }

    private function comments(Post|Teacher $page): HasMany
    {
        return $page instanceof Post ? $page->comments() : $page->hasMany(TeacherComment::class);
    }

    private function comment(string $type, User $author, Post|Teacher|null $page = null): Comment|TeacherComment
    {
        return $this->comments($page ?? $this->page($type, uniqid('s')))->create([
            'user_id' => $author->id, 'author_name' => $author->name, 'body' => 'Izoh matni', 'is_approved' => true,
        ]);
    }

    private function commentUrl(string $type, string $action, Model $comment): string
    {
        return route("{$type}.comments.{$action}", $type === 'post' ? [$comment->post, $comment] : $comment);
    }
}
