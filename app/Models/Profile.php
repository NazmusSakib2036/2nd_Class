<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'initials',
        'headline',
        'hero_greeting',
        'hero_intro',
        'typing_phrases',
        'about_title',
        'about_bio',
        'about_highlights',
        'location',
        'email',
        'phone',
        'availability_status',
        'is_available',
        'profile_image',
        'cv_path',
        'cv_filename',
        'years_experience',
        'projects_completed',
    ];

    protected function casts(): array
    {
        return [
            'typing_phrases' => 'array',
            'about_highlights' => 'array',
            'is_available' => 'boolean',
        ];
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        if (! $this->profile_image) {
            return null;
        }

        return asset('storage/'.$this->profile_image);
    }

    public function getHasCvAttribute(): bool
    {
        return $this->cv_path !== null && Storage::disk('public')->exists($this->cv_path);
    }
}
