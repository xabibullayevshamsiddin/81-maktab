<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;
use App\Helpers\StorageHelper;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = Post::query()
            ->select([
                'id',
                'category_id',
                'title',
                'title_en',
                'slug',
                'short_content',
                'short_content_en',
                'image',
                'created_at',
            ])
            ->with(['category:id,name,name_en'])
            ->latest();

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('title', 'like', '%'.$q.'%')
                    ->orWhere('title_en', 'like', '%'.$q.'%')
                    ->orWhere('slug', 'like', '%'.$q.'%')
                    ->orWhere('short_content', 'like', '%'.$q.'%')
                    ->orWhere('short_content_en', 'like', '%'.$q.'%');
            });
        }

        $posts = $query->paginate(10)->appends(request()->query());

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $postKinds = config('post_kinds', []);

        return view('admin.posts.create', compact('categories', 'postKinds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $postKindKeys = array_keys(config('post_kinds', []));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'post_kind' => ['required', 'in:'.implode(',', $postKindKeys ?: ['general', 'video_news', 'social'])],
            'short_content' => ['required', 'string'],
            'short_content_en' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => array_merge(
                ['nullable', 'file'],
                $this->videoUploadRules()
            ),
        ]);

        if ($request->hasFile('image')) {
            StorageHelper::ensureStoragePath('posts');
            $validated['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'posts');
        } else {
            $validated['image'] = null;
        }
        $validated['slug'] = $this->makeUniqueSlug($validated['title']);
        $validated['video_url'] = $this->normalizeVideoUrl($request->input('video_url'));
        unset($validated['video_file']);

        $validated['video_path'] = null;
        if ($request->hasFile('video_file')) {
            StorageHelper::ensureStoragePath('posts/videos');
            $validated['video_path'] = $request->file('video_file')->store('posts/videos', 'public');
        }

        Post::create($validated);
        $this->forgetPublicCaches();

        return redirect()->route('posts.index')->with('success', "Post qo'shildi.");

    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        $postKinds = config('post_kinds', []);

        return view('admin.posts.edit', compact('post', 'categories', 'postKinds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $postKindKeys = array_keys(config('post_kinds', []));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'post_kind' => ['required', 'in:'.implode(',', $postKindKeys ?: ['general', 'video_news', 'social'])],
            'short_content' => ['required', 'string'],
            'short_content_en' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => array_merge(
                ['nullable', 'file'],
                $this->videoUploadRules()
            ),
        ]);

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            if (! empty($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            if (!empty($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            StorageHelper::ensureStoragePath('posts');
            $validated['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'posts');
        } else {
            unset($validated['image']);
        }

        if ($post->title !== $validated['title']) {
            $validated['slug'] = $this->makeUniqueSlug($validated['title'], $post->id);
        }

        $validated['video_url'] = $this->normalizeVideoUrl($request->input('video_url'));
        unset($validated['video_file']);

        if ($request->boolean('remove_video_file')) {
            if (! empty($post->video_path)) {
                Storage::disk('public')->delete($post->video_path);
            }
            $validated['video_path'] = null;
        }

        if ($request->hasFile('video_file')) {
            if (! empty($post->video_path)) {
                Storage::disk('public')->delete($post->video_path);
            }
            StorageHelper::ensureStoragePath('posts/videos');
            $validated['video_path'] = $request->file('video_file')->store('posts/videos', 'public');
        }

        $post->update($validated);
        $this->forgetPublicCaches();

        return redirect()->route('posts.index')
            ->with('success', 'Post yangilandi.')
            ->with('toast_type', 'warning');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        if (!empty($post->image)) {
            Storage::disk('public')->delete($post->image);
        }
        if (! empty($post->video_path)) {
            Storage::disk('public')->delete($post->video_path);
        }

        $post->delete();
        $this->forgetPublicCaches();

        if ($request->input('return_to') === 'public') {
            return redirect()->route('post')
                ->with('success', "Yangilik o'chirildi.")
                ->with('toast_type', 'warning');
        }

        return redirect()->route('posts.index')
            ->with('error', "Post o'chirildi.")
            ->with('toast_type', 'error');
    }

    private function normalizeVideoUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $t = trim($url);

        if ($t === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $t)) {
            $t = 'https://'.ltrim($t, '/');
        }

        return $t;
    }

    /**
     * @return array<int, \Closure|string>
     */
    private function videoUploadRules(): array
    {
        return [
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof \Illuminate\Http\UploadedFile) {
                    return;
                }

                if (! $value->isValid()) {
                    $fail('Video fayl yuklanmadi yoki hajmi server limitidan oshib ketgan (PHP post_max_size / upload_max_filesize).');

                    return;
                }

                $ext = strtolower($value->getClientOriginalExtension());
                $realMime = $value->getMimeType(); // Server tomonidan fileinfo orqali aniqlangan, brauzer aytgani emas

                $allowedExt = ['mp4', 'webm'];
                $allowedMimes = ['video/mp4', 'video/webm'];

                if (! in_array($ext, $allowedExt, true) || ! in_array($realMime, $allowedMimes, true)) {
                    $fail('Video faqat MP4 yoki WebM formatida bo‘lishi kerak.');
                }
            },
        ];
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base !== '' ? $base : 'post';

        $existingSlugs = Post::query()
            ->where('slug', 'like', $slug.'%')
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->pluck('slug')
            ->all();

        if (! in_array($slug, $existingSlugs, true)) {
            return $slug;
        }

        $i = 2;
        while (in_array("{$slug}-{$i}", $existingSlugs, true)) {
            $i++;
        }

        return "{$slug}-{$i}";
    }

    private function forgetPublicCaches(): void
    {
        forget_public_content_caches();
    }
}
