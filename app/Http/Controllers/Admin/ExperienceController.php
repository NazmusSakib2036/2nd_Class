<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ParsesListInputs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExperienceRequest;
use App\Models\Experience;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    use ParsesListInputs;

    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        return view('admin.experiences.index', [
            'experiences' => Experience::query()->ordered()->get(),
        ]);
    }

    public function store(ExperienceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Experience::query()->create([
            'role_title' => $data['role_title'],
            'organization' => $data['organization'],
            'organization_url' => $data['organization_url'] ?? null,
            'employment_type' => $data['employment_type'] ?? null,
            'location' => $data['location'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'is_current' => $request->boolean('is_current'),
            'summary' => $data['summary'] ?? null,
            'responsibilities' => $this->parseList($data['responsibilities_text'] ?? null),
            'sort_order' => $data['sort_order'] ?? (Experience::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry added.');
    }

    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $data = $request->validated();

        $experience->update([
            'role_title' => $data['role_title'],
            'organization' => $data['organization'],
            'organization_url' => $data['organization_url'] ?? null,
            'employment_type' => $data['employment_type'] ?? null,
            'location' => $data['location'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'is_current' => $request->boolean('is_current'),
            'summary' => $data['summary'] ?? null,
            'responsibilities' => $this->parseList($data['responsibilities_text'] ?? null),
            'sort_order' => $data['sort_order'] ?? $experience->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry updated.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.experiences.index')->with('status', 'Experience entry deleted.');
    }
}
