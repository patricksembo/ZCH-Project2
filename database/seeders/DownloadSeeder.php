<?php

namespace Database\Seeders;

use App\Models\Download;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        $downloads = [
            ['title' => 'Patient Registration Form', 'category' => 'forms', 'date' => '2026-04-12', 'type' => 'Form', 'description' => 'Printable form for outpatient and inpatient registration.'],
            ['title' => 'Visiting Hours Guide', 'category' => 'guides', 'date' => '2026-03-02', 'type' => 'Guide', 'description' => 'Updated visitor access policy and ward-specific hours.'],
            ['title' => 'Maternal Care Information Pack', 'category' => 'patient-info', 'date' => '2026-02-16', 'type' => 'Patient Info', 'description' => 'Information for antenatal, delivery, and postnatal care pathways.'],
            ['title' => 'Laboratory Request Form', 'category' => 'forms', 'date' => '2026-01-25', 'type' => 'Form', 'description' => 'Standard request form for laboratory and diagnostics services.'],
            ['title' => 'Infection Prevention Policy', 'category' => 'policies', 'date' => '2025-12-10', 'type' => 'Policy', 'description' => 'Hospital policy on hygiene, PPE, and infection control protocols.'],
            ['title' => 'Emergency Preparedness Checklist', 'category' => 'guides', 'date' => '2025-11-08', 'type' => 'Guide', 'description' => 'Preparedness checklist for emergency response and referrals.'],
        ];

        foreach ($downloads as $download) {
            Download::query()->updateOrCreate(
                ['title' => $download['title']],
                $download
            );
        }
    }
}
