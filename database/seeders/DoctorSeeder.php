<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Soulos Nyirenda', 'specialty' => 'Urology Specialist', 'photo' => 'images/team/doctor-2.jpg'],
            ['name' => 'Dr. Jessica Chakwana', 'specialty' => 'Pediatrics Specialist', 'photo' => 'images/team/doctor-lab-3.jpg'],
            ['name' => 'Dr. Delia Munthali Mabedi', 'specialty' => 'ICU Specialist', 'photo' => 'images/team/doctor-lab-3.jpg'],
            ['name' => 'Dr. Maranatha Banda', 'specialty' => 'General Medicine', 'photo' => 'images/team/doctor-2.jpg'],
            ['name' => 'DR. Andyone E-Gov', 'specialty' => 'Software Developer', 'photo' => 'images/team/doctor-lab-3.jpg'],
            ['name' => 'Dr. Dzuze', 'specialty' => 'Chief Medical Officer', 'photo' => 'images/team/event-2.jpg'],
            ['name' => 'Mr. Chipembo Soko', 'specialty' => 'Radiology Specialist', 'photo' => 'images/team/doctor-2.jpg'],
            ['name' => 'Dr. Maguy Kabeya', 'specialty' => 'Obs & Gynaecology', 'photo' => 'images/team/doctor-lab-3.jpg'],
            ['name' => 'Dr. Olaf Bach', 'specialty' => 'Orthopedic Surgeon', 'photo' => 'images/team/event-2.jpg'],
        ];

        foreach ($doctors as $index => $doctor) {
            Doctor::query()->updateOrCreate(
                ['name' => $doctor['name']],
                [...$doctor, 'order' => $index]
            );
        }
    }
}
