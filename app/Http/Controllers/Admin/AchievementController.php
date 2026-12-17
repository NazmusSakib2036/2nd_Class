<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AchievementRequest;
use App\Models\Achievement;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        return view('admin.achievements.index', [
            'achievements' => Achievement::query()->ordered()->get(),
            'categories' => Achievement::CATEGORIES,
        ]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Achievement::query()->create([
            'title' => $data['title'],
            'category' => $data['category'],
            'issuer_or_org' => $data['issuer_or_org'] ?? null,
            'date_label' => $data['date_label'] ?? null,
            'description' => $data['description'],
            'credential_url' => $data['credential_url'] ?? null,
            'icon' => $data['icon'],
            'sort_order' => $data['sort_order'] ?? (Achievement::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.achievements.index')->with('status', 'Achievement created.');
    }

    public function update(AchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validated();

        $achievement->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'issuer_or_org' => $data['issuer_or_org'] ?? null,
            'date_label' => $data['date_label'] ?? null,
            'description' => $data['description'],
            'credential_url' => $data['credential_url'] ?? null,
            'icon' => $data['icon'],
            'sort_order' => $data['sort_order'] ?? $achievement->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.achievements.index')->with('status', 'Achievement updated.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.achievements.index')->with('status', 'Achievement deleted.');
    }
}
