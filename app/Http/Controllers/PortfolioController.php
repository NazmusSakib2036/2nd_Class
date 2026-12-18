<?php

namespace App\Http\Controllers;

use App\Data\ProjectData;
use App\Services\PortfolioDataService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    public function __construct(
        protected PortfolioDataService $portfolioData,
        protected SeoService $seo,
    ) {}

    public function index(): View
    {
        $data = $this->portfolioData->getPublicHomepageData();

        $meta = $this->seo->buildMeta($data['settings'], $data['profile'], [
            'canonical' => route('home'),
        ]);

        $personSchema = $this->seo->buildPersonJsonLd($data['profile'], $data['socialLinks']);

        return view('portfolio.index', array_merge($data, [
            'meta' => $meta,
            'personSchema' => $personSchema,
        ]));
    }

    public function projects(Request $request): View
    {
        $profile = $this->portfolioData->getProfile();
        $settings = $this->portfolioData->getSettings();
        $socialLinks = $this->portfolioData->getSocialLinks();

        $category = $request->string('category')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $projects = $this->portfolioData->getPublishedProjects();

        if ($category !== '' && $category !== 'All') {
            $projects = $projects->where('category', $category)->values();
        }

        if ($search !== '') {
            $projects = $projects->filter(function (ProjectData $project) use ($search): bool {
                $haystack = implode(' ', array_filter([
                    $project->title,
                    $project->tagline,
                    $project->description,
                ]));

                return mb_stripos($haystack, $search) !== false;
            })->values();
        }

        $categories = $this->portfolioData->getProjectCategories();

        $meta = $this->seo->buildMeta($settings, $profile, [
            'title' => 'Projects — '.($profile->full_name ?? 'Nazmus Sakib'),
            'description' => 'Explore web platforms, AI tools, security utilities, and client applications built by Nazmus Sakib.',
            'canonical' => route('projects.index'),
        ]);

        return view('portfolio.projects.index', [
            'profile' => $profile,
            'settings' => $settings,
            'projects' => $projects,
            'categories' => $categories,
            'activeCategory' => $category ?: 'All',
            'search' => $search,
            'footerSocialLinks' => $socialLinks->where('show_in_footer', true)->values(),
            'meta' => $meta,
        ]);
    }

    public function showProject(string $project): View
    {
        $projectItem = $this->portfolioData->findPublishedProject($project);

        if (! $projectItem) {
            abort(404);
        }

        $profile = $this->portfolioData->getProfile();
        $settings = $this->portfolioData->getSettings();
        $socialLinks = $this->portfolioData->getSocialLinks();

        $relatedProjects = $this->portfolioData->getPublishedProjects()
            ->reject(fn (ProjectData $item): bool => $item->slug === $projectItem->slug)
            ->take(3)
            ->values();

        $meta = $this->seo->buildMeta($settings, $profile, [
            'title' => "{$projectItem->title} — ".($profile->full_name ?? 'Nazmus Sakib'),
            'description' => $projectItem->tagline ?: str($projectItem->description)->limit(155)->value(),
            'og_image' => $projectItem->cover_url ?? $settings->og_image_url,
            'og_type' => 'article',
            'canonical' => route('projects.show', $projectItem),
        ]);

        $projectSchema = $this->seo->buildProjectJsonLd($projectItem, $profile);

        return view('portfolio.projects.show', [
            'profile' => $profile,
            'settings' => $settings,
            'project' => $projectItem,
            'relatedProjects' => $relatedProjects,
            'footerSocialLinks' => $socialLinks->where('show_in_footer', true)->values(),
            'meta' => $meta,
            'projectSchema' => $projectSchema,
        ]);
    }

    public function downloadCv(): BinaryFileResponse
    {
        $profile = $this->portfolioData->getProfile();
        $absolutePath = $this->portfolioData->resolveCvAbsolutePath();

        if (! $absolutePath) {
            abort(404, 'CV file is not currently available.');
        }

        $filename = $profile->cv_filename ?: 'Nazmus_Sakib_CV.pdf';

        return response()->download(
            $absolutePath,
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }
}
