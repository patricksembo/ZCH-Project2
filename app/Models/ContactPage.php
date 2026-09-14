<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactPage extends Model
{
    protected $fillable = [
        'title',
        'address',
        'phone_1',
        'phone_2',
        'email_1',
        'email_2',
        'map_embed_url',
    ];

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }
}
