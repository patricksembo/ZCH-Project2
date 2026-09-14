<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'hero_text',
        'faqs',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'faqs' => 'array',
        ];
    }

    public function units(): HasMany
    {
        return $this->hasMany(DepartmentUnit::class)->orderBy('order');
    }
}
