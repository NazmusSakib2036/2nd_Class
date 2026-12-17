<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'role_title',
        'organization',
        'organization_url',
        'employment_type',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'summary',
        'responsibilities',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'responsibilities' => 'array',
            'is_current' => 'boolean',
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

    public function getPeriodLabelAttribute(): string
    {
        $end = $this->is_current ? 'Present' : ($this->end_date ?: 'Present');

        return "{$this->start_date} – {$end}";
    }
}
