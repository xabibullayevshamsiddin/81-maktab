<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StandardImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_various_aspect_ratios_are_standardized_to_exact_1200x900(): void
    {
        Storage::fake('public');

        $imageService = app(ImageService::class);

        $cases = [
            ['name' => 'vertical-phone.jpg', 'w' => 720, 'h' => 1280],
            ['name' => 'ultrawide-banner.jpg', 'w' => 1800, 'h' => 720],
            ['name' => 'square-photo.png', 'w' => 800, 'h' => 800],
            ['name' => 'camera-3x2.jpg', 'w' => 1500, 'h' => 1000],
        ];

        foreach ($cases as $case) {
            $file = UploadedFile::fake()->image($case['name'], $case['w'], $case['h']);
            $storedPath = $imageService->storeStandardCardImage($file, 'posts');

            Storage::disk('public')->assertExists($storedPath);

            $bytes = Storage::disk('public')->get($storedPath);
            $size = @getimagesizefromstring($bytes);

            $this->assertIsArray($size, "Failed to inspect image for {$case['name']}");
            $this->assertSame(ImageService::STANDARD_WIDTH, $size[0], "Width mismatch for {$case['name']}");
            $this->assertSame(ImageService::STANDARD_HEIGHT, $size[1], "Height mismatch for {$case['name']}");
        }
    }

    public function test_post_upload_automatically_saves_standardized_4_by_3_image(): void
    {
        Storage::fake('public');

        $adminRole = Role::query()->firstOrCreate(['name' => User::ROLE_ADMIN], ['level' => 4]);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        $category = Category::query()->create(['name' => 'Tadbirlar']);

        $response = $this->actingAs($admin)->post(route('posts.store'), [
            'title' => 'Yangi standart rasmli post',
            'category_id' => $category->id,
            'post_kind' => 'general',
            'short_content' => 'Qisqa matn',
            'content' => 'To\'liq matn',
            'image' => UploadedFile::fake()->image('tall-mobile.jpg', 600, 1200),
        ]);

        $response->assertRedirect(route('posts.index'));

        $post = Post::query()->latest('id')->firstOrFail();
        Storage::disk('public')->assertExists($post->image);

        $bytes = Storage::disk('public')->get($post->image);
        $size = @getimagesizefromstring($bytes);

        $this->assertIsArray($size);
        $this->assertSame(1200, $size[0]);
        $this->assertSame(900, $size[1]);
    }

    public function test_artisan_standardize_command_normalizes_existing_post_images(): void
    {
        Storage::fake('public');

        $rawFile = UploadedFile::fake()->image('legacy-tall.jpg', 500, 900);
        $rawPath = $rawFile->store('posts', 'public');

        $category = Category::query()->create(['name' => 'Yangilik']);
        $post = Post::query()->create([
            'title' => 'Eski rasmli yangilik',
            'slug' => 'eski-rasmli-yangilik',
            'category_id' => $category->id,
            'short_content' => 'Qisqa',
            'content' => 'Matn',
            'image' => $rawPath,
        ]);

        $this->artisan('images:standardize')->assertSuccessful();

        $post->refresh();
        $this->assertNotSame($rawPath, $post->image);
        Storage::disk('public')->assertMissing($rawPath);
        Storage::disk('public')->assertExists($post->image);

        $size = @getimagesizefromstring(Storage::disk('public')->get($post->image));
        $this->assertSame([1200, 900], [$size[0], $size[1]]);

        // Re-running command must skip already standardized 1200x900 image
        $alreadyNormalizedPath = $post->image;
        $this->artisan('images:standardize')->assertSuccessful();
        $post->refresh();
        $this->assertSame($alreadyNormalizedPath, $post->image);
    }
}
