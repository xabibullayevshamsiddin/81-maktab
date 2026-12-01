<?php

namespace App\Http\Controllers;

use App\Helpers\StorageHelper;
use App\Models\Teacher;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = Teacher::query()->with('user')->latest();

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('full_name', 'like', '%'.$q.'%')
                    ->orWhere('subject', 'like', '%'.$q.'%')
                    ->orWhere('subject_en', 'like', '%'.$q.'%')
                    ->orWhere('lavozim', 'like', '%'.$q.'%')
                    ->orWhere('lavozim_en', 'like', '%'.$q.'%')
                    ->orWhere('toifa', 'like', '%'.$q.'%')
                    ->orWhere('toifa_en', 'like', '%'.$q.'%')
                    ->orWhere('grades', 'like', '%'.$q.'%')
                    ->orWhere('achievements', 'like', '%'.$q.'%')
                    ->orWhere('achievements_en', 'like', '%'.$q.'%')
                    ->orWhereHas('user', function ($u) use ($q): void {
                        $u->where('name', 'like', '%'.$q.'%')
                            ->orWhere('email', 'like', '%'.$q.'%')
                            ->orWhere('phone', 'like', '%'.$q.'%');
                    });
            });
        }

        $teachers = $query->paginate(10)->appends($request->query());

        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'lavozim' => ['nullable', 'string', 'max:255'],
            'lavozim_en' => ['nullable', 'string', 'max:255'],
            'toifa' => ['nullable', 'string', 'max:255'],
            'toifa_en' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'subject_en' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'grades' => ['nullable', 'string', 'max:255'],
            'achievements' => ['nullable', 'string', 'max:10000'],
            'achievements_en' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->normalizeTeacherSubjectFields($validated);

        $validated['slug'] = $this->makeUniqueSlug($validated['full_name']);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? true);
        $validated['sort_order'] = $this->nextSortOrder();
        $gradesTrim = trim((string) ($validated['grades'] ?? ''));
        $validated['grades'] = $gradesTrim !== '' ? $gradesTrim : null;

        if (! $request->hasFile('image')) {
            unset($validated['image']);
        } else {
            StorageHelper::ensureStoragePath('teachers');
            $validated['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'teachers', portraitFocus: true);
        }

        Teacher::create($validated);
        forget_public_teacher_caches();

        return redirect()->route('teachers.index')
            ->with('success', "Ustoz qo'shildi.")
            ->with('toast_type', 'success');
    }

    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'lavozim' => ['nullable', 'string', 'max:255'],
            'lavozim_en' => ['nullable', 'string', 'max:255'],
            'toifa' => ['nullable', 'string', 'max:255'],
            'toifa_en' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'subject_en' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'grades' => ['nullable', 'string', 'max:255'],
            'achievements' => ['nullable', 'string', 'max:10000'],
            'achievements_en' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->normalizeTeacherSubjectFields($validated);

        if ($teacher->full_name !== $validated['full_name']) {
            $validated['slug'] = $this->makeUniqueSlug($validated['full_name'], $teacher->id);
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $gradesTrim = trim((string) ($validated['grades'] ?? ''));
        $validated['grades'] = $gradesTrim !== '' ? $gradesTrim : null;

        if (! $request->hasFile('image')) {
            unset($validated['image']);
        } else {
            if (! empty($teacher->image)) {
                Storage::disk('public')->delete($teacher->image);
            }
            StorageHelper::ensureStoragePath('teachers');
            $validated['image'] = app(ImageService::class)->storeStandardCardImage($request->file('image'), 'teachers', portraitFocus: true);
        }

        $teacher->update($validated);
        forget_public_teacher_caches();

        return redirect()->route('teachers.index')
            ->with('success', 'Ustoz yangilandi.')
            ->with('toast_type', 'warning');
    }

    public function destroy(Teacher $teacher)
    {
        if (! empty($teacher->image)) {
            Storage::disk('public')->delete($teacher->image);
        }

        $teacher->delete();
        $this->resetTeachersAutoIncrement();
        forget_public_teacher_caches();
        forget_public_course_caches();

        return redirect()->route('teachers.index')
            ->with('error', "Ustoz o'chirildi.")
            ->with('toast_type', 'error');
    }

    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'teacher';

        $existingSlugs = Teacher::query()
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

    private function nextSortOrder(): int
    {
        return (int) Teacher::query()->max('sort_order') + 1;
    }

    private function resetTeachersAutoIncrement(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $nextId = ((int) Teacher::query()->max('id')) + 1;
        DB::statement('ALTER TABLE teachers AUTO_INCREMENT = '.$nextId);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function normalizeTeacherSubjectFields(array &$validated): void
    {
        $subject = trim((string) ($validated['subject'] ?? ''));
        $validated['subject'] = $subject !== '' ? $subject : null;
        $subjectEn = trim((string) ($validated['subject_en'] ?? ''));
        $validated['subject_en'] = $subjectEn !== '' ? $subjectEn : null;
    }
}
