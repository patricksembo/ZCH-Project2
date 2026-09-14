<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'title',
        'date',
        'venue',
        'type',
        'image',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    protected function imageFields(): array
    {
        return ['image'];
    }
}
