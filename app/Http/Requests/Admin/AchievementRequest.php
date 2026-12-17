<?php

namespace App\Http\Requests\Admin;

use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AchievementRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', Rule::in(Achievement::CATEGORIES)],
            'issuer_or_org' => ['nullable', 'string', 'max:160'],
            'date_label' => ['nullable', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:2000'],
            'credential_url' => ['nullable', 'url', 'max:255'],
            'icon' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
