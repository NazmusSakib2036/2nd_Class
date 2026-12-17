<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ParsesListInputs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\FileUploadService;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use ParsesListInputs;

    public function __construct(
        protected FileUploadService $fileUpload,
        protected PortfolioDataService $portfolioData,
    ) {}

    public function index(): View
    {
        $projects = Project::query()->ordered()->withCount('images')->with('images')->get();

        return view('admin.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_published' => true, 'sort_order' => Project::query()->max('sort_order') + 1]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->fileUpload->uploadImage($request->file('thumbnail'), 'projects/thumbnails');
        }

        $project = Project::query()->create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title']),
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'],
            'client_or_role' => $data['client_or_role'] ?? null,
            'category' => $data['category'],
            'technologies' => $this->parseList($data['technologies_text'] ?? null, true),
            'highlights' => $this->parseList($data['highlights_text'] ?? null),
            'github_url' => $data['github_url'] ?? null,
            'live_url' => $data['live_url'] ?? null,
            'thumbnail_path' => $thumbnailPath,
            'completed_year' => $data['completed_year'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => $data['sort_order'] ?? (Project::query()->max('sort_order') + 1),
        ]);

        $this->storeScreenshots($project, $request->file('screenshots', []));
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.form', [
            'project' => $project,
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();

        $thumbnailPath = $project->thumbnail_path;
        if ($request->boolean('remove_thumbnail')) {
            $this->fileUpload->delete($project->thumbnail_path);
            $thumbnailPath = null;
        }
        if ($request->hasFile('thumbnail')) {
            $this->fileUpload->delete($project->thumbnail_path);
            $thumbnailPath = $this->fileUpload->uploadImage($request->file('thumbnail'), 'projects/thumbnails');
        }

        $project->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $project->id),
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'],
            'client_or_role' => $data['client_or_role'] ?? null,
            'category' => $data['category'],
            'technologies' => $this->parseList($data['technologies_text'] ?? null, true),
            'highlights' => $this->parseList($data['highlights_text'] ?? null),
            'github_url' => $data['github_url'] ?? null,
            'live_url' => $data['live_url'] ?? null,
            'thumbnail_path' => $thumbnailPath,
            'completed_year' => $data['completed_year'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => $data['sort_order'] ?? $project->sort_order,
        ]);

        $this->storeScreenshots($project, $request->file('screenshots', []));
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->fileUpload->delete($project->thumbnail_path);
        foreach ($project->images as $image) {
            $this->fileUpload->delete($image->image_path);
        }

        $project->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }

    public function uploadImages(Request $request, Project $project): RedirectResponse
    {
        $request->validate([
            'screenshots' => ['required', 'array', 'max:10'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        $this->storeScreenshots($project, $request->file('screenshots', []), $request->input('caption'));
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Screenshots uploaded.');
    }

    public function destroyImage(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $this->fileUpload->delete($image->image_path);
        $image->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Screenshot deleted.');
    }

    public function setPrimaryImage(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $project->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        $this->portfolioData->clearCache();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Primary screenshot updated.');
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $files
     */
    protected function storeScreenshots(Project $project, array $files, ?string $caption = null): void
    {
        if (empty($files)) {
            return;
        }

        $nextOrder = ($project->images()->max('sort_order') ?? 0) + 1;
        $hasPrimary = $project->images()->where('is_primary', true)->exists();

        foreach ($files as $index => $file) {
            $path = $this->fileUpload->uploadImage($file, 'projects/screenshots');
            $project->images()->create([
                'image_path' => $path,
                'caption' => $caption,
                'sort_order' => $nextOrder + $index,
                'is_primary' => ! $hasPrimary && $index === 0,
            ]);
        }
    }

    protected function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (Project::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
