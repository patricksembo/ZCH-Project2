<?php

namespace Database\Seeders;

use App\Models\LeadershipMember;
use Illuminate\Database\Seeder;

class LeadershipMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['tier' => LeadershipMember::TIER_DIRECTOR_GENERAL, 'name' => 'Dr. Saulos Nyirenda', 'title' => 'Hospital Director General', 'photo' => 'images/team/doctormw-2a.jpg'],
            ['tier' => LeadershipMember::TIER_DEPUTY_DIRECTOR, 'name' => 'Dr. Delia Munthali Mabedi', 'title' => 'Deputy Hospital Director', 'photo' => 'images/team/d1.webp'],
            ['tier' => LeadershipMember::TIER_DEPUTY_DIRECTOR, 'name' => 'Dr. Jessica Chakwana', 'title' => 'Deputy Director', 'photo' => 'images/team/d3.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Mrs. Grace Banda', 'title' => 'Chief Nursing Officer', 'photo' => 'images/team/d4.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Mr. John Phiri', 'title' => 'Hospital Administrator', 'photo' => 'images/team/doctor-2.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Ms. Mary Kachale', 'title' => 'Chief Finance Officer', 'photo' => 'images/team/d3.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Mr. Chipembo Soko', 'title' => 'Human Resource Officer', 'photo' => 'images/team/doctor-lab-1.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Mr. David Mzere', 'title' => 'Procurement Officer', 'photo' => 'images/team/d4.jpg'],
            ['tier' => LeadershipMember::TIER_SENIOR_MANAGEMENT, 'name' => 'Mrs. Catherine Phiri', 'title' => 'Public Relations Officer', 'photo' => 'images/team/doctor-lab-3.jpg'],
        ];

        foreach ($members as $index => $member) {
            LeadershipMember::query()->updateOrCreate(
                ['name' => $member['name']],
                [...$member, 'order' => $index]
            );
        }
    }
}
