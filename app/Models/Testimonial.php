<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'patient_name',
        'quote',
        'rating',
        'department',
        'date_label',
        'photo',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'float',
        ];
    }

    protected function imageFields(): array
    {
        return ['photo'];
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->patient_name)) ?: [];

        return collect($words)
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}
