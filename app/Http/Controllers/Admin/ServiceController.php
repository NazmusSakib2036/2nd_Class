<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ParsesListInputs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ParsesListInputs;

    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->ordered()->get(),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Service::query()->create([
            'title' => $data['title'],
            'slug' => Str::slug(($data['slug'] ?? null) ?: $data['title']),
            'icon' => $data['icon'],
            'short_description' => $data['short_description'],
            'deliverables' => $this->parseList($data['deliverables_text'] ?? null),
            'sort_order' => $data['sort_order'] ?? (Service::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.services.index')->with('status', 'Service created.');
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->validated();

        $service->update([
            'title' => $data['title'],
            'slug' => Str::slug(($data['slug'] ?? null) ?: $data['title']),
            'icon' => $data['icon'],
            'short_description' => $data['short_description'],
            'deliverables' => $this->parseList($data['deliverables_text'] ?? null),
            'sort_order' => $data['sort_order'] ?? $service->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.services.index')->with('status', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.services.index')->with('status', 'Service deleted.');
    }
}
