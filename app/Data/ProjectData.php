<?php

namespace App\Data;

use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Support\Fluent;

/**
 * Lightweight routable container for manually configured portfolio projects.
 *
 * @extends Fluent<string, mixed>
 */
class ProjectData extends Fluent implements UrlRoutable
{
    public function getRouteKey(): mixed
    {
        return $this->get('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        return null;
    }

    public function resolveChildRouteBinding($childType, $value, $field): mixed
    {
        return null;
    }
}
