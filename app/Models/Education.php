<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'degree',
        'institution',
        'location',
        'start_year',
        'end_year',
        'is_current',
        'cgpa',
        'description',
        'coursework',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'coursework' => 'array',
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
        $end = $this->is_current ? 'Present' : ($this->end_year ?: 'Present');

        return "{$this->start_year} – {$end}";
    }
}
