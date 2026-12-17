<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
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
            'role_title' => ['required', 'string', 'max:160'],
            'organization' => ['required', 'string', 'max:160'],
            'organization_url' => ['nullable', 'url', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:120'],
            'start_date' => ['required', 'string', 'max:40'],
            'end_date' => ['nullable', 'string', 'max:40'],
            'is_current' => ['nullable', 'boolean'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'responsibilities_text' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
