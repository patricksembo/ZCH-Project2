<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'history_heading',
        'history_tagline',
        'history_paragraph_1',
        'history_paragraph_2',
        'history_highlight_title',
        'history_highlight_text',
        'history_image',
        'history_image_caption',
        'compass_cards',
        'core_values',
        'training_heading',
        'training_image',
        'training_image_caption',
        'training_paragraph_1',
        'training_paragraph_2',
        'milestones',
        'bottom_cta_title',
        'bottom_cta_text',
        'bottom_cta_button_1_text',
        'bottom_cta_button_1_url',
        'bottom_cta_button_2_text',
        'bottom_cta_button_2_url',
    ];

    protected function casts(): array
    {
        return [
            'compass_cards' => 'array',
            'core_values' => 'array',
            'milestones' => 'array',
        ];
    }

    protected function imageFields(): array
    {
        return ['history_image', 'training_image'];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
