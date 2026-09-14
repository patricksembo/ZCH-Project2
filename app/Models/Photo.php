<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'description',
        'image',
        'full_image',
        'order',
    ];

    protected function imageFields(): array
    {
        return ['image', 'full_image'];
    }
}
