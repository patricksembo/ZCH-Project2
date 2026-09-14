<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AudioClip extends Model
{
    protected $fillable = [
        'title',
        'narrator',
        'duration_label',
        'audio_file',
        'description',
        'category',
        'order',
    ];

    public function audioUrl(): string
    {
        return str_starts_with($this->audio_file, 'http')
            ? $this->audio_file
            : asset(ltrim($this->audio_file, '/'));
    }
}
