<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'name',
        'specialty',
        'photo',
        'order',
    ];

    protected function imageFields(): array
    {
        return ['photo'];
    }
}
