<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'initials' => ['required', 'string', 'max:10'],
            'headline' => ['required', 'string', 'max:255'],
            'hero_greeting' => ['required', 'string', 'max:80'],
            'hero_intro' => ['required', 'string', 'max:1000'],
            'typing_phrases_text' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_bio' => ['required', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'availability_status' => ['nullable', 'string', 'max:160'],
            'is_available' => ['nullable', 'boolean'],
            'years_experience' => ['nullable', 'string', 'max:20'],
            'projects_completed' => ['nullable', 'string', 'max:20'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_profile_image' => ['nullable', 'boolean'],
        ];
    }
}
