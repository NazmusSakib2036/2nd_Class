<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialLinkRequest;
use App\Models\SocialLink;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        return view('admin.social-links.index', [
            'socialLinks' => SocialLink::query()->ordered()->get(),
        ]);
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SocialLink::query()->create([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon' => $data['icon'],
            'show_in_hero' => $request->boolean('show_in_hero'),
            'show_in_footer' => $request->boolean('show_in_footer', true),
            'sort_order' => $data['sort_order'] ?? (SocialLink::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.social-links.index')->with('status', 'Social link added.');
    }

    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $data = $request->validated();

        $socialLink->update([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon' => $data['icon'],
            'show_in_hero' => $request->boolean('show_in_hero'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'sort_order' => $data['sort_order'] ?? $socialLink->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.social-links.index')->with('status', 'Social link updated.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.social-links.index')->with('status', 'Social link deleted.');
    }
}
