<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'icon',
        'image',
        'description',
        'link_url',
        'order',
    ];

    protected function imageFields(): array
    {
        return ['image'];
    }
}
