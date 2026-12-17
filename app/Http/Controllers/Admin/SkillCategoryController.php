<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillCategoryRequest;
use App\Models\SkillCategory;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class SkillCategoryController extends Controller
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function store(SkillCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SkillCategory::query()->create([
            'name' => $data['name'],
            'slug' => Str::slug(($data['slug'] ?? null) ?: $data['name']),
            'icon' => $data['icon'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? (SkillCategory::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill category created.');
    }

    public function update(SkillCategoryRequest $request, SkillCategory $skillCategory): RedirectResponse
    {
        $data = $request->validated();

        $skillCategory->update([
            'name' => $data['name'],
            'slug' => Str::slug(($data['slug'] ?? null) ?: $data['name']),
            'icon' => $data['icon'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? $skillCategory->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill category updated.');
    }

    public function destroy(SkillCategory $skillCategory): RedirectResponse
    {
        $skillCategory->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill category deleted.');
    }
}
