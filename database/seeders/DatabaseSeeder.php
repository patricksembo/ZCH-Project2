<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            HomePageSeeder::class,
            DoctorSeeder::class,
            LeadershipMemberSeeder::class,
            TestimonialSeeder::class,
            PhotoSeeder::class,
            VideoSeeder::class,
            AudioClipSeeder::class,
            FacilitySeeder::class,
            FaqSeeder::class,
            ServiceSeeder::class,
            SiteSettingSeeder::class,
            AboutPageSeeder::class,
            OrganizationPageSeeder::class,
            ContactPageSeeder::class,
            NewsPostSeeder::class,
            EventSeeder::class,
            VacancySeeder::class,
            DownloadSeeder::class,
            DepartmentSeeder::class,
        ]);
    }
}
