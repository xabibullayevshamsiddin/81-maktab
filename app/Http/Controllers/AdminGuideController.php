<?php

namespace App\Http\Controllers;

use App\Helpers\StorageHelper;
use App\Models\Guide;
use App\Models\GuideCategory;
use App\Services\ImageService;
use App\Support\GuideChapters;
use App\Support\GuideVideoLimit;
use App\Support\PublicStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminGuideController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $categoryId = $request->query('category');

        $guides = Guide::query()
            ->with('category')
            ->withCount(['progress as watched_count' => fn ($w) => $w->whereNotNull('completed_at')])
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('summary', 'like', $like));
            })
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->when($categoryId === 'none', fn ($query) => $query->whereNull('guide_category_id'))
            ->when(is_numeric($categoryId), fn ($query) => $query->where('guide_category_id', (int) $categoryId))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $categories = GuideCategory::query()->ordered()->withCount('guides')->get();

        $stats = [
            'total' => Guide::query()->count(),
            'published' => Guide::query()->where('is_published', true)->count(),
            'views' => (int) Guide::query()->sum('views'),
            'helpful_yes' => (int) Guide::query()->sum('helpful_yes'),
            'helpful_no' => (int) Guide::query()->sum('helpful_no'),
        ];

        return view('admin.guides.index', compact('guides', 'categories', 'stats', 'q', 'status', 'categoryId'));
    }

    public function create(): View
    {
        return view('admin.guides.create', [
            'guide' => new Guide(['is_published' => true, 'sort_order' => (int) Guide::query()->max('sort_order') + 1]),
            'categories' => GuideCategory::query()->ordered()->get(),
            'maxVideoMb' => GuideVideoLimit::maxMb(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);

        $guide = new Guide($data);
        $guide->slug = Guide::makeUniqueSlug($data['title']);
        $guide->created_by = $request->user()?->id;
        $this->applyMedia($request, $guide);
        $guide->save();

        $this->forgetCaches();

        return redirect()->route('admin.guides.index')
            ->with('success', "Qo'llanma qo'shildi.")
            ->with('toast_type', 'success');
    }

    public function edit(Guide $guide): View
    {
        return view('admin.guides.edit', [
            'guide' => $guide,
            'categories' => GuideCategory::query()->ordered()->get(),
            'maxVideoMb' => GuideVideoLimit::maxMb(),
        ]);
    }

    public function update(Request $request, Guide $guide): RedirectResponse
    {
        $data = $this->validated($request, $guide);

        if ($guide->title !== $data['title']) {
            $guide->slug = Guide::makeUniqueSlug($data['title'], $guide->id);
        }

        $guide->fill($data);
        $this->applyMedia($request, $guide);
        $guide->save();

        $this->forgetCaches();

        return redirect()->route('admin.guides.index')
            ->with('success', "Qo'llanma yangilandi.")
            ->with('toast_type', 'success');
    }

    public function togglePublish(Guide $guide): RedirectResponse
    {
        $guide->is_published = ! $guide->is_published;
        if ($guide->is_published && ! $guide->published_at) {
            $guide->published_at = now();
        }
        $guide->save();

        $this->forgetCaches();

        return back()
            ->with('success', $guide->is_published ? "Qo'llanma nashr qilindi." : "Qo'llanma qoralamaga o'tkazildi.")
            ->with('toast_type', 'success');
    }

    public function destroy(Guide $guide): RedirectResponse
    {
        PublicStorage::delete($guide->video_path);
        PublicStorage::delete($guide->cover_image);
        $guide->delete();

        $this->forgetCaches();

        return redirect()->route('admin.guides.index')
            ->with('success', "Qo'llanma o'chirildi.")
            ->with('toast_type', 'warning');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Guide $guide): array
    {
        $maxMb = GuideVideoLimit::maxMb();
        $source = (string) $request->input('video_source', 'none');
        $hasStoredFile = $guide && filled($guide->video_path) && ! $request->boolean('remove_video_file');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'guide_category_id' => ['nullable', 'integer', Rule::exists('guide_categories', 'id')],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:20000'],
            'audiences' => ['nullable', 'array'],
            'audiences.*' => ['string', Rule::in(Guide::AUDIENCES)],
            'video_source' => ['required', Rule::in(['none', Guide::SOURCE_FILE, Guide::SOURCE_URL])],
            'video_file' => array_filter([
                $source === Guide::SOURCE_FILE && ! $hasStoredFile ? 'required' : 'nullable',
                $this->videoFileRule($maxMb),
            ]),
            'video_url' => [
                $source === Guide::SOURCE_URL ? 'required' : 'nullable',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && filled($value) && ! filter_var($this->normalizeUrl($value), FILTER_VALIDATE_URL)) {
                        $fail("Video havolasi noto'g'ri. To'liq manzil kiriting (https://...).");
                    }
                },
            ],
            'duration' => [
                'nullable',
                'string',
                'max:12',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && filled($value) && GuideChapters::parseDuration($value) === null) {
                        $fail("Davomiylik formati: 5:30 yoki 1:02:03.");
                    }
                },
            ],
            'chapters_text' => ['nullable', 'string', 'max:4000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover' => ['nullable', 'boolean'],
            'remove_video_file' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'video_file.required' => "Video faylni tanlang yoki «Havola» usuliga o'ting.",
            'video_url.required' => 'YouTube yoki Telegram havolasini kiriting.',
            'title.required' => 'Sarlavha kiritilishi shart.',
            'summary.required' => 'Qisqa tavsif kiritilishi shart.',
        ]);

        $isPublished = $request->boolean('is_published');

        return [
            'title' => trim($validated['title']),
            'guide_category_id' => $validated['guide_category_id'] ?? null,
            'summary' => trim($validated['summary']),
            'body' => filled($validated['body'] ?? null) ? trim($validated['body']) : null,
            'audiences' => array_values(array_unique($validated['audiences'] ?? [])) ?: null,
            'video_source' => $source === 'none' ? null : $source,
            'video_url' => $source === Guide::SOURCE_URL ? $this->normalizeUrl((string) $validated['video_url']) : null,
            'duration_seconds' => GuideChapters::parseDuration($validated['duration'] ?? null),
            'chapters' => GuideChapters::parse($validated['chapters_text'] ?? null) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($guide?->published_at ?? now()) : $guide?->published_at,
        ];
    }

    private function applyMedia(Request $request, Guide $guide): void
    {
        // Muqova rasmi
        if ($request->boolean('remove_cover') && filled($guide->cover_image)) {
            PublicStorage::delete($guide->cover_image);
            $guide->cover_image = null;
        }

        if ($request->hasFile('cover_image')) {
            $oldCover = $guide->cover_image;
            $guide->cover_image = app(ImageService::class)->storeStandardCardImage($request->file('cover_image'), 'guides/covers');
            PublicStorage::delete($oldCover);
        }

        // Video fayl: faqat "file" usulida saqlanadi; usul o'zgarsa eski fayl o'chiriladi.
        $usesFile = $guide->video_source === Guide::SOURCE_FILE;

        if ($usesFile && $request->hasFile('video_file')) {
            $oldVideo = $guide->video_path;
            StorageHelper::ensureStoragePath('guides/videos');
            $guide->video_path = $request->file('video_file')->store('guides/videos', 'public');
            PublicStorage::delete($oldVideo);
        } elseif ((! $usesFile || $request->boolean('remove_video_file')) && filled($guide->video_path)) {
            PublicStorage::delete($guide->video_path);
            $guide->video_path = null;
        }

        if ($guide->video_source === Guide::SOURCE_FILE && blank($guide->video_path)) {
            $guide->video_source = null;
        }
    }

    private function videoFileRule(int $maxMb): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($maxMb): void {
            if (! $value instanceof UploadedFile) {
                return;
            }

            if (! $value->isValid()) {
                $fail("Video yuklanmadi: fayl {$maxMb} MB dan katta yoki ulanish uzildi. Katta videoni YouTube yoki Telegram kanalga joylab, havolasini qo'ying.");

                return;
            }

            if ($value->getSize() > GuideVideoLimit::maxBytes()) {
                $sizeMb = number_format($value->getSize() / 1048576, 1);
                $fail("Video hajmi {$sizeMb} MB — ruxsat etilgani {$maxMb} MB. Katta videoni YouTube yoki Telegram kanalga joylab, havolasini qo'ying.");

                return;
            }

            $ext = strtolower($value->getClientOriginalExtension());
            $mime = (string) $value->getMimeType();

            if (! in_array($ext, config('guides.video_extensions', ['mp4', 'webm']), true)
                || ! in_array($mime, config('guides.video_mimes', ['video/mp4', 'video/webm']), true)) {
                $fail("Video faqat MP4 yoki WebM formatida bo'lishi kerak.");
            }
        };
    }

    private function normalizeUrl(string $url): string
    {
        $url = trim($url);

        if ($url !== '' && ! preg_match('#^https?://#i', $url)) {
            $url = 'https://'.ltrim($url, '/');
        }

        return $url;
    }

    private function forgetCaches(): void
    {
        Cache::forget('sitemap_urls');
    }
}
