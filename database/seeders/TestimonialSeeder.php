<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['patient_name' => 'Esther Banda', 'department' => 'Maternity & Childbirth', 'date_label' => 'March 2025', 'rating' => 5.0, 'quote' => "The maternity team at Zomba Central Hospital treated me like family. During my delivery, the nurses were so encouraging and professional. I felt safe and cared for every step of the way. My baby boy arrived healthy, and I'll forever be grateful."],
            ['patient_name' => 'John Phiri', 'department' => 'General Surgery', 'date_label' => 'January 2025', 'rating' => 4.5, 'quote' => 'After my hernia surgery, I was nervous about recovery, but the surgical ward staff were exceptional. They explained everything, managed my pain with care, and followed up even after discharge. Truly world-class dedication.'],
            ['patient_name' => 'Grace Mwale', 'department' => 'Pediatrics (Mother)', 'date_label' => 'December 2024', 'rating' => 5.0, 'quote' => 'My 3-year-old daughter had severe malaria. The pediatric team worked tirelessly, day and night. They not only saved her life but also comforted me as a worried mother. The new children\'s wing is a blessing for Zomba.'],
            ['patient_name' => 'Davie Likongwe', 'department' => 'Chronic Care / Diabetes', 'date_label' => 'February 2025', 'rating' => 5.0, 'quote' => 'Living with diabetes requires constant monitoring. The outpatient clinic at Zomba Central Hospital made managing my condition easier. The staff are respectful, medication is consistently available, and the health talks changed my lifestyle.'],
            ['patient_name' => 'Ruth Nkhoma', 'department' => 'Emergency & Trauma', 'date_label' => 'November 2024', 'rating' => 5.0, 'quote' => 'I was rushed to the emergency department after a road accident. The trauma team acted swiftly, with compassion and skill. Thanks to their fast decision-making and the modern equipment, I recovered faster than expected. Asante sana!'],
            ['patient_name' => 'Hastings Maluwa', 'department' => 'Mental Health & Counseling', 'date_label' => 'April 2025', 'rating' => 4.0, 'quote' => "Seeking mental health support was never easy for me. But the counseling unit at Zomba Central Hospital is a safe haven. The therapists listened without judgment and guided me back to stability. I'm living proof that healing starts here."],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['patient_name' => $testimonial['patient_name']],
                [...$testimonial, 'order' => $index]
            );
        }
    }
}
