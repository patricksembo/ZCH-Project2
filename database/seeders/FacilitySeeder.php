<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['title' => 'Modern Wards', 'tag' => 'Patient Care', 'icon' => 'fas fa-bed', 'image' => 'images/facilities/wads.jpg', 'description' => 'Comfortable inpatient wards designed for safe recovery, attentive nursing support, and dignified care.'],
            ['title' => 'Emergency Services', 'tag' => '24/7 Response', 'icon' => 'fas fa-ambulance', 'image' => 'images/facilities/ambulance.jpg', 'description' => 'Round-the-clock emergency care with rapid triage, dedicated teams, and essential lifesaving equipment.'],
            ['title' => 'Advanced Imaging', 'tag' => 'Diagnostics', 'icon' => 'fas fa-x-ray', 'image' => 'images/facilities/theater.jpg', 'description' => 'Imaging support that helps clinicians make timely, accurate decisions for treatment and follow-up care.'],
            ['title' => 'Laboratory', 'tag' => 'Testing', 'icon' => 'fas fa-flask', 'image' => 'images/facilities/lab.jpg', 'description' => 'A dependable diagnostic laboratory focused on accurate results, efficient processing, and patient safety.'],
            ['title' => 'Parking Facility', 'tag' => 'Convenience', 'icon' => 'fas fa-parking', 'image' => 'images/facilities/packing.jpg', 'description' => 'Accessible parking spaces that make hospital visits easier for patients, guardians, and other visitors.'],
            ['title' => 'Free WiFi', 'tag' => 'Connected', 'icon' => 'fas fa-wifi', 'image' => 'images/facilities/Free-wifi.png', 'description' => 'Complimentary internet access in key public areas to support communication, updates, and convenience.'],
        ];

        foreach ($facilities as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['title' => $facility['title']],
                [...$facility, 'order' => $index]
            );
        }
    }
}
