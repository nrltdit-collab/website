<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'excerpt',
    'category',
    'read_time',
    'image',
    'body',
    'takeaways',
    'seo_title',
    'seo_description',
    'published',
])]
class BlogPost extends Model
{
    /**
     * Public URL for this post.
     */
    public function url(): string
    {
        return '/blog/'.$this->slug;
    }

    /**
     * Public URL for the hero image, or null when unset.
     */
    public function imageUrl(): ?string
    {
        $path = $this->image;

        if (! is_string($path) || $path === '') {
            return null;
        }

        return asset($path);
    }
}
