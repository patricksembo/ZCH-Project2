<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question' => 'What services does Zomba Central Hospital provide?', 'answer' => 'Zomba Central Hospital provides specialised and general healthcare services including emergency care, surgery, maternity services, paediatrics, orthopaedic care, laboratory services, radiology, outpatient services, and inpatient care.'],
            ['question' => 'Where is Zomba Central Hospital located?', 'answer' => 'Zomba Central Hospital is located in Zomba City, Malawi, serving patients from the Eastern Region and surrounding districts.'],
            ['question' => 'Does the hospital operate 24 hours a day?', 'answer' => 'Yes. The hospital provides 24/7 emergency and critical healthcare services, including ambulance and emergency response support.'],
            ['question' => 'How can I contact Zomba Central Hospital?', 'answer' => 'Patients and visitors can contact the hospital through the official phone numbers, email addresses, or by visiting the hospital administration offices during working hours.'],
            ['question' => 'Does the hospital provide ambulance services?', 'answer' => 'Yes. Zomba Central Hospital provides emergency ambulance and patient transfer services for urgent medical cases and referrals.'],
            ['question' => 'Are specialist doctors available at the hospital?', 'answer' => 'Yes. The hospital has qualified specialists in areas such as paediatrics, obstetrics and gynaecology, orthopaedics, surgery, nutrition, and internal medicine.'],
            ['question' => 'Can patients book appointments in advance?', 'answer' => 'Yes. Patients can schedule appointments for consultations, specialist clinics, and follow-up visits through the hospital booking procedures.'],
            ['question' => 'Does ZCH accept referrals from other hospitals?', 'answer' => 'Yes. The hospital serves as a referral hospital and accepts patients referred from district hospitals, clinics, and other healthcare facilities.'],
            ['question' => 'What should patients bring when visiting?', 'answer' => 'Patients are encouraged to bring identification documents, health records, referral letters if any, and prescribed medications when visiting the hospital.'],
            ['question' => 'Does the hospital provide maternity services?', 'answer' => 'Yes. Zomba Central Hospital offers antenatal care, maternity services, postnatal care, neonatal care, immunisation services, and paediatric healthcare services.'],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                [...$faq, 'order' => $index]
            );
        }
    }
}
