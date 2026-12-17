<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\Project;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Support\Collection;

class SeoService
{
    /**
     * @return array<string, mixed>
     */
    public function buildMeta(?WebsiteSetting $settings, ?Profile $profile, array $overrides = []): array
    {
        $defaultTitle = $settings?->site_title ?: ($profile?->full_name ? "{$profile->full_name} — Full-Stack Web Developer" : 'Nazmus Sakib — Portfolio');
        $defaultDescription = $settings?->meta_description ?: ($profile?->hero_intro ?: '');

        return [
            'title' => $overrides['title'] ?? $defaultTitle,
            'description' => $overrides['description'] ?? $defaultDescription,
            'keywords' => $overrides['keywords'] ?? ($settings?->meta_keywords ?? ''),
            'og_title' => $overrides['og_title'] ?? ($settings?->og_title ?: ($overrides['title'] ?? $defaultTitle)),
            'og_description' => $overrides['og_description'] ?? ($settings?->og_description ?: ($overrides['description'] ?? $defaultDescription)),
            'og_image' => $overrides['og_image'] ?? $settings?->og_image_url ?? $profile?->profile_image_url,
            'og_type' => $overrides['og_type'] ?? 'website',
            'canonical' => $overrides['canonical'] ?? ($settings?->canonical_url ?: url()->current()),
            'robots' => ($settings?->robots_index ?? true) ? 'index, follow' : 'noindex, nofollow',
        ];
    }

    /**
     * @param  Collection<int, SocialLink>  $socialLinks
     * @return array<string, mixed>
     */
    public function buildPersonJsonLd(?Profile $profile, Collection $socialLinks): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $profile?->full_name ?? 'Nazmus Sakib',
            'jobTitle' => $profile?->headline ?? 'Full-Stack Web Developer',
            'description' => $profile?->hero_intro ?? '',
            'url' => url('/'),
            'sameAs' => $socialLinks->pluck('url')->values()->all(),
            'alumniOf' => [
                '@type' => 'CollegeOrUniversity',
                'name' => 'Northern University Bangladesh',
            ],
        ];
    }

    public function buildProjectJsonLd(Project $project, ?Profile $profile): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareSourceCode',
            'name' => $project->title,
            'description' => $project->description,
            'url' => route('projects.show', $project),
            'codeRepository' => $project->github_url,
            'programmingLanguage' => $project->technologies ?? [],
            'author' => [
                '@type' => 'Person',
                'name' => $profile?->full_name ?? 'Nazmus Sakib',
            ],
        ];
    }
}
