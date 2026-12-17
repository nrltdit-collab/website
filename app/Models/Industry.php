<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Support\Concerns\FlushesResponseCache;

#[Fillable([
    'slug',
    'name',
    'meta_title',
    'meta_description',
    'card',
    'content',
    'published',
])]
class Industry extends Model
{
    use FlushesResponseCache;

    /**
     * Attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'card' => 'array',
            'content' => 'array',
            'published' => 'boolean',
        ];
    }

    /**
     * Scope to published industries only.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    /**
     * Public URL of the industry page.
     */
    public function url(): string
    {
        return url('industries/' . $this->slug);
    }
}
