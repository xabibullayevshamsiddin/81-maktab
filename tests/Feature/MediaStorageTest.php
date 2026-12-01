<?php

namespace Tests\Feature;

use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'filesystems.disks.public.driver' => 'media-db',
            'filesystems.disks.public.root' => '',
            'filesystems.disks.public.url' => 'http://localhost/media',
        ]);

        Storage::forgetDisk('public');
    }

    public function test_media_is_stored_in_database_and_served_by_route(): void
    {
        $disk = Storage::disk('public');
        $disk->put('avatars/test.webp', 'binary-content');

        $this->assertTrue($disk->exists('avatars/test.webp'));
        $this->assertSame('binary-content', $disk->get('avatars/test.webp'));
        $this->assertDatabaseHas('media_files', ['path' => 'avatars/test.webp']);

        $this->assertStringContainsString('/media/avatars/test.webp', (string) app_storage_asset('avatars/test.webp'));

        $this->get('/media/avatars/test.webp')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertSee('binary-content');

        $disk->delete('avatars/test.webp');

        $this->get('/media/avatars/test.webp')->assertNotFound();
    }

    public function test_image_upload_works_on_database_disk(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg', 400, 300);

        $path = app(ImageService::class)->uploadAndOptimize($file, 'avatars');

        $this->assertTrue(Storage::disk('public')->exists($path));
        $this->assertDatabaseHas('media_files', ['path' => $path]);

        $this->get('/media/'.$path)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }
}
