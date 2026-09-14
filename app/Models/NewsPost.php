<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsPost extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'slug',
        'byline',
        'excerpt',
        'body',
        'featured_image',
        'is_featured',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'date',
        ];
    }

    protected function imageFields(): array
    {
        return ['featured_image'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $post): void {
            if (blank($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
