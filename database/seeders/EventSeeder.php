<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['title' => 'New Year Health Planning', 'date' => '2026-01-10', 'venue' => 'Main Board Room', 'type' => 'Planning', 'image' => 'images/gallery/gallery-04a1.jpg', 'description' => 'Annual planning for service readiness, departmental priorities, and hospital performance targets.'],
            ['title' => 'Maternal & Child Outreach Day', 'date' => '2026-03-18', 'venue' => 'Maternity Wing', 'type' => 'Outreach', 'image' => 'images/services/nu.jpg', 'description' => 'Community maternal and newborn health awareness, education, and referral support activities.'],
            ['title' => 'Diagnostic Open Clinic', 'date' => '2026-05-22', 'venue' => 'Diagnostics Block', 'type' => 'Clinic', 'image' => 'images/services/service-three.jpg', 'description' => 'Public diagnostic screening, guidance, and counselling support for patients and families.'],
            ['title' => 'Emergency Simulation Drill', 'date' => '2026-07-09', 'venue' => 'Emergency Unit', 'type' => 'Training', 'image' => 'images/facilities/ambulance.jpg', 'description' => 'Emergency and ICU rapid response drill involving multidisciplinary teams and readiness checks.'],
            ['title' => 'Medical Review Conference', 'date' => '2026-10-16', 'venue' => 'Conference Hall', 'type' => 'Conference', 'image' => 'images/services/service-one1.jpg', 'description' => 'A medical case review and care quality improvement session for clinical teams and department leads.'],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['title' => $event['title']],
                $event
            );
        }
    }
}
