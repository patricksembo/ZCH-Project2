<?php

namespace Database\Seeders;

use App\Models\OrganizationPage;
use Illuminate\Database\Seeder;

class OrganizationPageSeeder extends Seeder
{
    public function run(): void
    {
        OrganizationPage::query()->updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Organization Charts',
                'organogram_heading' => 'ZCH Organogram',
                'organogram_intro' => 'Our structured approach to healthcare management and clinical excellence.',
                'organogram_image' => 'images/gallery/organogram1.png',
                'structure_heading' => 'ZCH Organisational Structure',
                'structure_intro' => 'Our structured approach to healthcare management and clinical excellence.',
                'structure_image' => 'images/gallery/structure.jpg',
                'cta_title' => 'Dedicated to Your Health & Well-being',
                'cta_text' => 'Our doors are always open for those in need of compassionate and professional healthcare. Join us in our mission to build a healthier community.',
                'cta_button_1_text' => 'Get in Touch',
                'cta_button_1_url' => 'frontend.contact',
                'cta_button_2_text' => 'Our Services',
                'cta_button_2_url' => 'frontend.services',
            ]
        );
    }
}
