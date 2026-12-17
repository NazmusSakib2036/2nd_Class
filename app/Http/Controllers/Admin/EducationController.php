<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ParsesListInputs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EducationRequest;
use App\Models\Education;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    use ParsesListInputs;

    public function __construct(protected PortfolioDataService $portfolioData) {}

    public function index(): View
    {
        return view('admin.educations.index', [
            'educations' => Education::query()->ordered()->get(),
        ]);
    }

    public function store(EducationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Education::query()->create([
            'degree' => $data['degree'],
            'institution' => $data['institution'],
            'location' => $data['location'] ?? null,
            'start_year' => $data['start_year'],
            'end_year' => $data['end_year'] ?? null,
            'is_current' => $request->boolean('is_current'),
            'cgpa' => $data['cgpa'] ?? null,
            'description' => $data['description'] ?? null,
            'coursework' => $this->parseList($data['coursework_text'] ?? null, true),
            'sort_order' => $data['sort_order'] ?? (Education::query()->max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.educations.index')->with('status', 'Education entry added.');
    }

    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $data = $request->validated();

        $education->update([
            'degree' => $data['degree'],
            'institution' => $data['institution'],
            'location' => $data['location'] ?? null,
            'start_year' => $data['start_year'],
            'end_year' => $data['end_year'] ?? null,
            'is_current' => $request->boolean('is_current'),
            'cgpa' => $data['cgpa'] ?? null,
            'description' => $data['description'] ?? null,
            'coursework' => $this->parseList($data['coursework_text'] ?? null, true),
            'sort_order' => $data['sort_order'] ?? $education->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.educations.index')->with('status', 'Education entry updated.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();
        $this->portfolioData->clearCache();

        return redirect()->route('admin.educations.index')->with('status', 'Education entry deleted.');
    }
}
