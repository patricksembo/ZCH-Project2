<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'header_logo',
        'footer_logo',
        'footer_about_text',
        'address',
        'email',
        'emergency_phone',
        'toll_free_phone',
        'ombudsman_phone',
        'ombudsman_email',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'github_url',
        'copyright_text',
    ];

    protected function imageFields(): array
    {
        return ['header_logo', 'footer_logo'];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
