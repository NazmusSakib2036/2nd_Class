<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ParsesListInputs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\Profile;
use App\Services\FileUploadService;
use App\Services\PortfolioDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use ParsesListInputs;

    public function __construct(
        protected FileUploadService $fileUpload,
        protected PortfolioDataService $portfolioData,
    ) {}

    public function edit(): View
    {
        $profile = Profile::query()->firstOrFail();

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();
        $data = $request->validated();

        $profileImage = $profile->profile_image;

        if ($request->boolean('remove_profile_image')) {
            $this->fileUpload->delete($profile->profile_image);
            $profileImage = null;
        }

        if ($request->hasFile('profile_image')) {
            $this->fileUpload->delete($profile->profile_image);
            $profileImage = $this->fileUpload->uploadImage($request->file('profile_image'), 'profile');
        }

        $highlights = $profile->about_highlights ?? [];
        if ($request->filled('highlights_json')) {
            $decoded = json_decode($request->input('highlights_json'), true);
            if (is_array($decoded)) {
                $highlights = $decoded;
            }
        }

        $profile->update([
            'full_name' => $data['full_name'],
            'initials' => strtoupper($data['initials']),
            'headline' => $data['headline'],
            'hero_greeting' => $data['hero_greeting'],
            'hero_intro' => $data['hero_intro'],
            'typing_phrases' => $this->parseList($data['typing_phrases_text'] ?? null),
            'about_title' => $data['about_title'] ?? null,
            'about_bio' => $data['about_bio'],
            'about_highlights' => $highlights,
            'location' => $data['location'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'availability_status' => $data['availability_status'] ?? null,
            'is_available' => $request->boolean('is_available'),
            'years_experience' => $data['years_experience'] ?? '2+',
            'projects_completed' => $data['projects_completed'] ?? '9+',
            'profile_image' => $profileImage,
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.profile.edit')->with('status', 'Profile and Hero section updated.');
    }

    public function uploadCv(Request $request): RedirectResponse
    {
        $request->validate([
            'cv_file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $profile = Profile::query()->firstOrFail();
        $this->fileUpload->delete($profile->cv_path);

        $uploaded = $this->fileUpload->uploadPdf($request->file('cv_file'), 'cv');
        $profile->update([
            'cv_path' => $uploaded['path'],
            'cv_filename' => $uploaded['original_name'],
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.profile.edit')->with('status', 'CV / Resume PDF uploaded successfully.');
    }

    public function deleteCv(): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();
        $this->fileUpload->delete($profile->cv_path);

        $profile->update([
            'cv_path' => null,
            'cv_filename' => null,
        ]);

        $this->portfolioData->clearCache();

        return redirect()->route('admin.profile.edit')->with('status', 'CV file removed.');
    }
}
