<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'national_id',
        'phone',
        'email',
        'address',
        'department',
        'position_title',
        'employment_type',
        'years_experience',
        'highest_qualification',
        'institution_name',
        'year_completed',
        'certifications',
        'cv_file',
        'academic_certificates',
        'cover_letter',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'academic_certificates' => 'array',
        ];
    }

    public function fullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
