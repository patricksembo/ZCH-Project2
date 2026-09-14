<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = [
        'title',
        'category',
        'date',
        'type',
        'description',
        'file',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function fileUrl(): ?string
    {
        if (blank($this->file)) {
            return null;
        }

        return str_starts_with($this->file, 'http')
            ? $this->file
            : asset(ltrim($this->file, '/'));
    }
}
