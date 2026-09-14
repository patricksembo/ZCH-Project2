<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class OrganizationPage extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'organogram_heading',
        'organogram_intro',
        'organogram_image',
        'structure_heading',
        'structure_intro',
        'structure_image',
        'cta_title',
        'cta_text',
        'cta_button_1_text',
        'cta_button_1_url',
        'cta_button_2_text',
        'cta_button_2_url',
    ];

    protected function imageFields(): array
    {
        return ['organogram_image', 'structure_image'];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
