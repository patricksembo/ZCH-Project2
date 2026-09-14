<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        AboutPage::query()->updateOrCreate(
            ['id' => 1],
            [
                'title' => 'About Page',
                'history_heading' => 'Our History & Legacy',
                'history_tagline' => 'Serving the Community Since 1930s.',
                'history_paragraph_1' => 'Zomba Central Hospital was established in the 1930s with a vision to provide quality healthcare services to the people of Zomba and surrounding districts. What started as a modest 50-bed facility has grown into a comprehensive healthcare institution serving thousands of patients every year.',
                'history_paragraph_2' => 'Over the decades, we have continued to evolve by adopting modern medical technologies and expanding our services to meet growing healthcare needs. Our commitment to excellence, compassion, and patient-centered care remains at the heart of everything we do.',
                'history_highlight_title' => 'Tertiary & Teaching Hospital:',
                'history_highlight_text' => 'A referral centre and training hub supporting clinical education, specialist care, and national health priorities across Malawi.',
                'history_image' => 'images/about/1a.jpg',
                'history_image_caption' => 'Early infrastructure of Zomba medical facilities — foundation of care',
                'compass_cards' => [
                    ['icon' => 'fas fa-eye', 'title' => 'Vision', 'text' => 'To be a centre of excellence in the provision of tertiary health services using cutting-edge technology in the South Eastern Zone.'],
                    ['icon' => 'fas fa-bullhorn', 'title' => 'Mission', 'text' => 'To provide specialised, quality tertiary healthcare services to patients and clients in the South Eastern Zone and beyond.'],
                    ['icon' => 'fas fa-tasks', 'title' => 'Mandate', 'text' => 'Tertiary referral & teaching hospital responsible for specialised healthcare, emergency care, inpatient/outpatient services, medical training, research, and referral support to districts within the South Eastern Region of Malawi and beyond.'],
                ],
                'core_values' => [
                    ['icon' => 'fas fa-handshake', 'label' => 'Teamwork'],
                    ['icon' => 'fas fa-user-shield', 'label' => 'Privacy'],
                    ['icon' => 'fas fa-file-signature', 'label' => 'Informed Consent'],
                    ['icon' => 'fas fa-heartbeat', 'label' => 'Safety'],
                    ['icon' => 'fas fa-balance-scale', 'label' => 'Integrity'],
                    ['icon' => 'fas fa-hourglass-half', 'label' => 'Reliability'],
                    ['icon' => 'fas fa-users', 'label' => 'Equal Opportunities'],
                    ['icon' => 'fas fa-user-lock', 'label' => 'Confidentiality'],
                    ['icon' => 'fas fa-comment-dots', 'label' => 'Veracity'],
                    ['icon' => 'fas fa-virus-slash', 'label' => 'Infection Prevention'],
                    ['icon' => 'fas fa-clipboard-check', 'label' => 'Accountability'],
                    ['icon' => 'fas fa-user-check', 'label' => 'Responsibility'],
                ],
                'training_heading' => 'The Training School Legacy',
                'training_image' => 'images/services/nu.jpg',
                'training_image_caption' => 'Nursing cohort, Zomba General Hospital - 1960s',
                'training_paragraph_1' => 'For generations, Zomba Central Hospital has been a cornerstone of health worker education in Malawi. Our training programmes have produced nurses, midwives, and clinical officers who serve communities across the country and beyond.',
                'training_paragraph_2' => 'Through partnerships with the Ministry of Health and academic institutions, we continue to strengthen practical training, mentorship, and professional development — ensuring that every cohort carries forward our standards of compassionate, competent care.',
                'milestones' => [
                    ['year' => '1930s', 'icon' => 'fas fa-hospital', 'title' => 'Hospital Established', 'text' => 'Founded as a modest facility with 50 beds and basic medical services for the Zomba community.'],
                    ['year' => '1950s', 'icon' => 'fas fa-building', 'title' => 'Major Expansion', 'text' => 'Added a surgical wing and maternity department to meet growing regional healthcare demand.'],
                    ['year' => '1980s', 'icon' => 'fas fa-microscope', 'title' => 'Modern Laboratory', 'text' => 'Upgraded diagnostic facilities and laboratory equipment to support advanced clinical care.'],
                    ['year' => '2020s', 'icon' => 'fas fa-laptop-medical', 'title' => 'Digital Transformation', 'text' => 'Introduced electronic health records, telemedicine support, and modern hospital information systems.'],
                ],
                'bottom_cta_title' => 'Dedicated to Your Health & Well-being',
                'bottom_cta_text' => 'Our doors are always open for those in need of compassionate and professional healthcare. Join us in our mission to build a healthier community.',
                'bottom_cta_button_1_text' => 'Get in Touch',
                'bottom_cta_button_1_url' => 'frontend.contact',
                'bottom_cta_button_2_text' => 'Our Services',
                'bottom_cta_button_2_url' => 'frontend.services',
            ]
        );
    }
}
