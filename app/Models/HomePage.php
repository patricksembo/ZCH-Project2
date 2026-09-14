<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class HomePage extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'sliders',
        'cta_blocks',
        'about_title',
        'about_subtitle',
        'about_paragraph_1',
        'about_paragraph_2',
        'about_image',
        'about_button_url',
        'stats',
        'leadership_title',
        'leadership_highlight',
        'leadership_intro',
        'leaders',
        'news_title',
        'news_highlight',
        'news_intro',
        'news_items',
        'partners_title',
        'partners_subtitle',
        'partners',
        'bottom_cta_title',
        'bottom_cta_text',
        'bottom_cta_button_1_text',
        'bottom_cta_button_1_url',
        'bottom_cta_button_2_text',
        'bottom_cta_button_2_url',
        'bottom_cta_background_image',
    ];

    protected function casts(): array
    {
        return [
            'sliders' => 'array',
            'cta_blocks' => 'array',
            'stats' => 'array',
            'leaders' => 'array',
            'news_items' => 'array',
            'partners' => 'array',
        ];
    }

    protected function imageFields(): array
    {
        return ['about_image', 'bottom_cta_background_image'];
    }

    protected function imageCollectionFields(): array
    {
        return [
            'sliders' => ['background_image'],
            'leaders' => ['image'],
            'news_items' => ['image'],
            'partners' => ['logo'],
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }

    public static function resolveUrl(?string $value): string
    {
        if (blank($value)) {
            return '#';
        }

        if (str_starts_with($value, 'http') || str_starts_with($value, 'tel:') || str_starts_with($value, 'mailto:')) {
            return $value;
        }

        if (Route::has($value)) {
            return route($value);
        }

        return url($value);
    }

    public static function assetUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}
