<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        $categories = SkillCategory::query()->ordered()->with(['skills'])->get();

        return view('admin.skills.index', [
            'categories' => $categories,
        ]);
    }

    public function store(SkillRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Skill::query()->create([
            'skill_category_id' => $data['skill_category_id'],
            'name' => $data['name'],
            'icon' => $data['icon'] ?? 'code',
            'proficiency_level' => $data['proficiency_level'],
            'proficiency_tier' => $data['proficiency_tier'],
            'summary' => $data['summary'] ?? null,
            'sort_order' => $data['sort_order'] ?? (Skill::query()->where('skill_category_id', $data['skill_category_id'])->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill added.');
    }

    public function update(SkillRequest $request, Skill $skill): RedirectResponse
    {
        $data = $request->validated();

        $skill->update([
            'skill_category_id' => $data['skill_category_id'],
            'name' => $data['name'],
            'icon' => $data['icon'] ?? $skill->icon,
            'proficiency_level' => $data['proficiency_level'],
            'proficiency_tier' => $data['proficiency_tier'],
            'summary' => $data['summary'] ?? null,
            'sort_order' => $data['sort_order'] ?? $skill->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill updated.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.skills.index')->with('status', 'Skill removed.');
    }
}
