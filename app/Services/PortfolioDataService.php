<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;

class PortfolioDataService
{
    public const CACHE_KEY = 'portfolio.public_homepage_data';

    protected ?Profile $cachedProfile = null;

    protected ?WebsiteSetting $cachedSettings = null;

    public function getProfile(): ?Profile
    {
        return $this->cachedProfile ??= Profile::query()->first();
    }

    public function getSettings(): ?WebsiteSetting
    {
        return $this->cachedSettings ??= WebsiteSetting::query()->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function getPublicHomepageData(): array
    {
        $profile = $this->getProfile();
        $settings = $this->getSettings();

        $skillCategories = SkillCategory::query()
            ->active()
            ->ordered()
            ->with(['activeSkills'])
            ->get();

        $services = Service::query()
            ->active()
            ->ordered()
            ->get();

        $featuredProjects = Project::query()
            ->published()
            ->featured()
            ->ordered()
            ->with(['images'])
            ->get();

        $otherProjects = Project::query()
            ->published()
            ->where('is_featured', false)
            ->ordered()
            ->with(['images'])
            ->get();

        $experiences = Experience::query()
            ->active()
            ->ordered()
            ->get();

        $educations = Education::query()
            ->active()
            ->ordered()
            ->get();

        $achievements = Achievement::query()
            ->active()
            ->ordered()
            ->get();

        $socialLinks = SocialLink::query()
            ->active()
            ->ordered()
            ->get();

        return [
            'profile' => $profile,
            'settings' => $settings,
            'skillCategories' => $skillCategories,
            'services' => $services,
            'featuredProjects' => $featuredProjects,
            'otherProjects' => $otherProjects,
            'experiences' => $experiences,
            'educations' => $educations,
            'achievements' => $achievements,
            'socialLinks' => $socialLinks,
            'heroSocialLinks' => $socialLinks->where('show_in_hero', true)->values(),
            'footerSocialLinks' => $socialLinks->where('show_in_footer', true)->values(),
        ];
    }

    public function clearCache(): void
    {
        $this->cachedProfile = null;
        $this->cachedSettings = null;
    }
}
