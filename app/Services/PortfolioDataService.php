<?php

namespace App\Services;

use App\Data\ProjectData;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Fluent;

/**
 * Loads portfolio content and site settings directly from config/portfolio.php
 * without any database dependency.
 */
class PortfolioDataService
{
    public function getProfile(): Fluent
    {
        $data = config('portfolio.profile', []);
        $profileImage = $data['profile_image'] ?? null;
        $cvPath = $data['cv_path'] ?? null;

        return new Fluent(array_merge($data, [
            'profile_image_url' => $this->resolveAssetUrl($profileImage),
            'has_cv' => $this->resolveFilePath($cvPath) !== null,
        ]));
    }

    public function getSettings(): Fluent
    {
        $data = config('portfolio.settings', []);

        return new Fluent(array_merge($data, [
            'og_image_url' => $this->resolveAssetUrl($data['og_image_path'] ?? null),
        ]));
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getSkillCategories(): Collection
    {
        return collect(config('portfolio.skill_categories', []))
            ->filter(fn (array $category): bool => (bool) ($category['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $category): Fluent {
                $skills = collect($category['skills'] ?? [])
                    ->filter(fn (array $skill): bool => (bool) ($skill['is_active'] ?? true))
                    ->sortBy('sort_order')
                    ->values()
                    ->map(fn (array $skill): Fluent => new Fluent($skill));

                unset($category['skills']);

                return new Fluent(array_merge($category, [
                    'activeSkills' => $skills,
                ]));
            });
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getServices(): Collection
    {
        return collect(config('portfolio.services', []))
            ->filter(fn (array $service): bool => (bool) ($service['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $service): Fluent => new Fluent($service));
    }

    /**
     * @return Collection<int, ProjectData>
     */
    public function getPublishedProjects(): Collection
    {
        return collect(config('portfolio.projects', []))
            ->filter(fn (array $project): bool => (bool) ($project['is_published'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $project): ProjectData => $this->hydrateProject($project));
    }

    public function findPublishedProject(string $slug): ?ProjectData
    {
        return $this->getPublishedProjects()
            ->first(fn (ProjectData $project): bool => $project->slug === $slug);
    }

    /**
     * @return Collection<int, string>
     */
    public function getProjectCategories(): Collection
    {
        return $this->getPublishedProjects()
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getExperiences(): Collection
    {
        return collect(config('portfolio.experiences', []))
            ->filter(fn (array $item): bool => (bool) ($item['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $item): Fluent {
                $end = ($item['is_current'] ?? false) ? 'Present' : (($item['end_date'] ?? null) ?: 'Present');

                return new Fluent(array_merge($item, [
                    'period_label' => ($item['start_date'] ?? '').' – '.$end,
                ]));
            });
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getEducations(): Collection
    {
        return collect(config('portfolio.educations', []))
            ->filter(fn (array $item): bool => (bool) ($item['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $item): Fluent {
                $end = ($item['is_current'] ?? false) ? 'Present' : (($item['end_year'] ?? null) ?: 'Present');

                return new Fluent(array_merge($item, [
                    'period_label' => ($item['start_year'] ?? '').' – '.$end,
                ]));
            });
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getAchievements(): Collection
    {
        return collect(config('portfolio.achievements', []))
            ->filter(fn (array $item): bool => (bool) ($item['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $item): Fluent => new Fluent($item));
    }

    /**
     * @return Collection<int, Fluent>
     */
    public function getSocialLinks(): Collection
    {
        return collect(config('portfolio.social_links', []))
            ->filter(fn (array $link): bool => (bool) ($link['is_active'] ?? true))
            ->sortBy('sort_order')
            ->values()
            ->map(fn (array $link): Fluent => new Fluent($link));
    }

    /**
     * @return array<string, mixed>
     */
    public function getPublicHomepageData(): array
    {
        $profile = $this->getProfile();
        $settings = $this->getSettings();
        $publishedProjects = $this->getPublishedProjects();
        $socialLinks = $this->getSocialLinks();

        return [
            'profile' => $profile,
            'settings' => $settings,
            'skillCategories' => $this->getSkillCategories(),
            'services' => $this->getServices(),
            'featuredProjects' => $publishedProjects->where('is_featured', true)->values(),
            'otherProjects' => $publishedProjects->where('is_featured', false)->values(),
            'experiences' => $this->getExperiences(),
            'educations' => $this->getEducations(),
            'achievements' => $this->getAchievements(),
            'socialLinks' => $socialLinks,
            'heroSocialLinks' => $socialLinks->where('show_in_hero', true)->values(),
            'footerSocialLinks' => $socialLinks->where('show_in_footer', true)->values(),
        ];
    }

    public function resolveCvAbsolutePath(): ?string
    {
        return $this->resolveFilePath($this->getProfile()->cv_path);
    }

    public function clearCache(): void
    {
        // Kept for compatibility; config-backed data is always read fresh.
    }

    protected function hydrateProject(array $project): ProjectData
    {
        $images = collect($project['images'] ?? [])
            ->sortBy([
                ['is_primary', 'desc'],
                ['sort_order', 'asc'],
            ])
            ->values()
            ->map(fn (array $image): Fluent => new Fluent(array_merge($image, [
                'image_url' => $this->resolveAssetUrl($image['image_path'] ?? null),
            ])));

        $coverUrl = $this->resolveAssetUrl($project['thumbnail_path'] ?? null)
            ?? $images->first()?->image_url;

        $updatedAt = ! empty($project['updated_at'])
            ? Carbon::parse($project['updated_at'])
            : null;

        return new ProjectData(array_merge($project, [
            'images' => $images,
            'cover_url' => $coverUrl,
            'updated_at' => $updatedAt,
        ]));
    }

    protected function resolveAssetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (is_file(public_path($path))) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    protected function resolveFilePath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $publicFile = public_path($path);
        if (is_file($publicFile)) {
            return $publicFile;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        return null;
    }
}
