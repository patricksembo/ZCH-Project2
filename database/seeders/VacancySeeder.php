<?php

namespace Database\Seeders;

use App\Models\Vacancy;
use Illuminate\Database\Seeder;

class VacancySeeder extends Seeder
{
    public function run(): void
    {
        $vacancies = [
            ['title' => 'Registered Nurse - Maternity Ward', 'category' => 'nursing', 'date' => '2026-10-15', 'type' => 'Full-time', 'description' => 'Provide antenatal, delivery, and postnatal nursing care within the maternity ward under the supervision of the senior midwife.'],
            ['title' => 'Medical Officer - General Medicine', 'category' => 'clinical', 'date' => '2026-10-20', 'type' => 'Full-time', 'description' => 'Diagnose and treat adult patients across general medicine outpatient and inpatient services.'],
            ['title' => 'Laboratory Technician', 'category' => 'clinical', 'date' => '2026-10-25', 'type' => 'Contract', 'description' => 'Perform routine and specialised laboratory tests supporting diagnosis and treatment across departments.'],
            ['title' => 'Hospital Administrator', 'category' => 'administrative', 'date' => '2026-11-01', 'type' => 'Full-time', 'description' => 'Oversee daily administrative operations, procurement coordination, and departmental reporting.'],
            ['title' => 'Ambulance Driver', 'category' => 'support-services', 'date' => '2026-11-05', 'type' => 'Full-time', 'description' => 'Operate hospital ambulances for emergency response, patient transfers, and referrals.'],
            ['title' => 'Human Resource Officer', 'category' => 'administrative', 'date' => '2026-11-10', 'type' => 'Full-time', 'description' => 'Support recruitment, staff records, and employee relations across hospital departments.'],
        ];

        foreach ($vacancies as $vacancy) {
            Vacancy::query()->updateOrCreate(
                ['title' => $vacancy['title']],
                $vacancy
            );
        }
    }
}
