<?php

namespace App\Http\Controllers;

use App\Models\GuideCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminGuideCategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if (! isset($data['sort_order'])) {
            $data['sort_order'] = (int) GuideCategory::query()->max('sort_order') + 1;
        }

        GuideCategory::create($data);

        return redirect()->route('admin.guides.index')
            ->with('success', "Bo'lim qo'shildi.")
            ->with('toast_type', 'success');
    }

    public function update(Request $request, GuideCategory $guideCategory): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] ??= $guideCategory->sort_order;

        $guideCategory->update($data);

        return redirect()->route('admin.guides.index')
            ->with('success', "Bo'lim yangilandi.")
            ->with('toast_type', 'success');
    }

    public function destroy(GuideCategory $guideCategory): RedirectResponse
    {
        // Qo'llanmalar o'chmaydi — "Bo'limsiz" bo'lib qoladi (nullOnDelete).
        $guideCategory->delete();

        return redirect()->route('admin.guides.index')
            ->with('success', "Bo'lim o'chirildi. Undagi qo'llanmalar bo'limsiz qoldi.")
            ->with('toast_type', 'warning');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'name_ru' => ['nullable', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9 -]+$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], [
            'name.required' => "Bo'lim nomini kiriting.",
            'icon.regex' => "Ikonka nomi faqat kichik lotin harflari, raqam va tirechadan iborat bo'lsin (masalan: user-graduate).",
        ]);

        return array_map(fn ($v) => is_string($v) ? (trim($v) === '' ? null : trim($v)) : $v, $data);
    }
}
