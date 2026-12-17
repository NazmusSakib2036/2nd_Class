<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    public const CATEGORIES = [
        'University Leadership',
        'Technical Activities',
        'Developer Communities',
        'Certifications',
        'Professional Achievements',
    ];

    protected $fillable = [
        'title',
        'category',
        'issuer_or_org',
        'date_label',
        'description',
        'credential_url',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
