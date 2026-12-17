<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'site_title',
        'site_tagline',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image_path',
        'canonical_url',
        'robots_index',
        'default_theme',
        'allow_theme_toggle',
        'contact_notification_email',
        'email_notifications_enabled',
        'footer_text',
        'google_analytics_id',
    ];

    protected function casts(): array
    {
        return [
            'robots_index' => 'boolean',
            'allow_theme_toggle' => 'boolean',
            'email_notifications_enabled' => 'boolean',
        ];
    }

    public function getOgImageUrlAttribute(): ?string
    {
        if (! $this->og_image_path) {
            return null;
        }

        return asset('storage/'.$this->og_image_path);
    }
}
