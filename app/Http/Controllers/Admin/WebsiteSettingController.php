<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebsiteSettingRequest;
use App\Models\WebsiteSetting;
use App\Services\FileUploadService;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    public function __construct(
        protected FileUploadService $fileUpload,
        protected PortfolioDataService $portfolioData,
    ) {}

    public function edit(): View
    {
        $settings = WebsiteSetting::query()->firstOrFail();

        return view('admin.settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(WebsiteSettingRequest $request): RedirectResponse
    {
        $settings = WebsiteSetting::query()->firstOrFail();
        $data = $request->validated();

        $ogImage = $settings->og_image_path;
        if ($request->boolean('remove_og_image')) {
            $this->fileUpload->delete($settings->og_image_path);
            $ogImage = null;
        }
        if ($request->hasFile('og_image')) {
            $this->fileUpload->delete($settings->og_image_path);
            $ogImage = $this->fileUpload->uploadImage($request->file('og_image'), 'seo');
        }

        $settings->update([
            'site_title' => $data['site_title'],
            'site_tagline' => $data['site_tagline'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'meta_keywords' => $data['meta_keywords'] ?? null,
            'og_title' => $data['og_title'] ?? null,
            'og_description' => $data['og_description'] ?? null,
            'og_image_path' => $ogImage,
            'canonical_url' => $data['canonical_url'] ?? null,
            'robots_index' => $request->boolean('robots_index'),
            'default_theme' => $data['default_theme'],
            'allow_theme_toggle' => $request->boolean('allow_theme_toggle'),
            'contact_notification_email' => $data['contact_notification_email'] ?? null,
            'email_notifications_enabled' => $request->boolean('email_notifications_enabled'),
            'footer_text' => $data['footer_text'] ?? null,
            'google_analytics_id' => $data['google_analytics_id'] ?? null,
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.settings.edit')->with('status', 'Website, SEO & Theme settings updated.');
    }
}
