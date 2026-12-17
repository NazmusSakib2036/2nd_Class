<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SocialLink;
use App\Services\PortfolioDataService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $socialLinks = SocialLink::query()->active()->ordered()->get();

        $category = $request->string('category')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $query = Project::query()->published()->ordered()->with(['images']);

        if ($category !== '' && $category !== 'All') {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->get();
        $categories = Project::query()->published()->distinct()->pluck('category')->filter()->values();

        $meta = $this->seo->buildMeta($settings, $profile, [
            'title' => 'Projects — '.($profile?->full_name ?? 'Nazmus Sakib'),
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

    public function showProject(Project $project): View
    {
        if (! $project->is_published && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $project->load(['images']);
        $profile = $this->portfolioData->getProfile();
        $settings = $this->portfolioData->getSettings();
        $socialLinks = SocialLink::query()->active()->ordered()->get();

        $relatedProjects = Project::query()
            ->published()
            ->where('id', '!=', $project->id)
            ->ordered()
            ->limit(3)
            ->get();

        $meta = $this->seo->buildMeta($settings, $profile, [
            'title' => "{$project->title} — ".($profile?->full_name ?? 'Nazmus Sakib'),
            'description' => $project->tagline ?: str($project->description)->limit(155)->value(),
            'og_image' => $project->cover_url ?? $settings?->og_image_url,
            'og_type' => 'article',
            'canonical' => route('projects.show', $project),
        ]);

        $projectSchema = $this->seo->buildProjectJsonLd($project, $profile);

        return view('portfolio.projects.show', [
            'profile' => $profile,
            'settings' => $settings,
            'project' => $project,
            'relatedProjects' => $relatedProjects,
            'footerSocialLinks' => $socialLinks->where('show_in_footer', true)->values(),
            'meta' => $meta,
            'projectSchema' => $projectSchema,
        ]);
    }

    public function downloadCv(): BinaryFileResponse
    {
        $profile = $this->portfolioData->getProfile();

        if (! $profile || ! $profile->cv_path || ! Storage::disk('public')->exists($profile->cv_path)) {
            abort(404, 'CV file is not currently available.');
        }

        $filename = $profile->cv_filename ?: 'Nazmus_Sakib_CV.pdf';

        return response()->download(
            Storage::disk('public')->path($profile->cv_path),
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }
}
