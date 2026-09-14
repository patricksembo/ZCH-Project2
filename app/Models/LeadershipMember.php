<?php

namespace App\Models;

use App\Models\Concerns\NormalizesImages;
use Illuminate\Database\Eloquent\Model;

class LeadershipMember extends Model
{
    use NormalizesImages;

    public const TIER_DIRECTOR_GENERAL = 'director-general';

    public const TIER_DEPUTY_DIRECTOR = 'deputy-director';

    public const TIER_SENIOR_MANAGEMENT = 'senior-management';

    protected $fillable = [
        'tier',
        'name',
        'title',
        'photo',
        'order',
    ];

    protected function imageFields(): array
    {
        return ['photo'];
    }
}
