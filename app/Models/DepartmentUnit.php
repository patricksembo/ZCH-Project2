<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentUnit extends Model
{
    use NormalizesImages;

    protected $fillable = [
        'department_id',
        'slug',
        'title',
        'hero_image',
        'content_text',
        'content_image',
        'services',
        'hours',
        'contact_phone',
        'contact_email',
        'summary',
        'related_units',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'related_units' => 'array',
        ];
    }

    protected function imageFields(): array
    {
        return ['hero_image', 'content_image'];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
