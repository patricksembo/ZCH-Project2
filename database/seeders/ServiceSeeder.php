<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['title' => 'Emergency Care', 'icon' => 'fas fa-briefcase-medical', 'image' => 'images/services/service-foura.jpg', 'link_url' => 'frontend.contact', 'description' => '24/7 emergency stabilization and urgent treatment for trauma, severe infections, breathing distress, and critical medical events.'],
            ['title' => 'Operation & Surgery', 'icon' => 'fas fa-user-md', 'image' => 'images/services/service-fivea.jpg', 'link_url' => 'frontend.departments.surgical', 'description' => 'Safe surgical procedures with pre-operative evaluation, modern theatre protocols, and structured post-operative recovery support.'],
            ['title' => 'Outdoor Checkup', 'icon' => 'fas fa-stethoscope', 'image' => 'images/slider/slider-bg-1a.jpg', 'link_url' => 'frontend.appointment', 'description' => 'Daily outpatient reviews for adults and children including clinical assessment, routine diagnostics, and follow-up care planning.'],
            ['title' => 'Ambulance Service', 'icon' => 'fas fa-ambulance', 'image' => 'images/services/slider-bg-1c.jpg', 'link_url' => 'frontend.contact', 'description' => 'Rapid transport for emergencies and referrals, with in-transit monitoring and communication to prepare receiving teams.'],
            ['title' => 'Medicine & Pharmacy', 'icon' => 'fas fa-pills', 'image' => 'images/team/doctor-lab-3a1.jpg', 'link_url' => 'frontend.departments.medical', 'description' => 'Reliable access to prescribed medicines, dosage counseling, and medication safety guidance by licensed pharmacy staff.'],
            ['title' => 'Blood Testing', 'icon' => 'fas fa-vial', 'image' => 'images/team/1doctor-lab-3a.jpg', 'link_url' => 'frontend.departments.diagnostic', 'description' => 'Comprehensive lab testing with timely reporting for full blood count, infection screens, and treatment response tracking.'],
        ];

        foreach ($services as $index => $service) {
            Service::query()->updateOrCreate(
                ['title' => $service['title']],
                [...$service, 'order' => $index]
            );
        }
    }
}
