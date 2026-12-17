<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EducationRequest extends FormRequest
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
            'degree' => ['required', 'string', 'max:180'],
            'institution' => ['required', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:120'],
            'start_year' => ['required', 'string', 'max:20'],
            'end_year' => ['nullable', 'string', 'max:20'],
            'is_current' => ['nullable', 'boolean'],
            'cgpa' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:2000'],
            'coursework_text' => ['nullable', 'string', 'max:1500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
