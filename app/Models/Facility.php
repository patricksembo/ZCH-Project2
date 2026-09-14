<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'tag',
        'icon',
        'image',
        'description',
        'order',
    ];

    protected function imageFields(): array
    {
        return ['image'];
    }
}
