<?php

namespace Database\Seeders;

use App\Models\ContactPage;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    public function run(): void
    {
        ContactPage::query()->updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Contact Page',
                'address' => 'PO Box 16122 Zomba Central Hospital, Zomba, Malawi',
                'phone_1' => '(+265) 123-456-789',
                'phone_2' => '(+265) 123-456-790',
                'email_1' => 'info@zomba.mw',
                'email_2' => 'info@zomba.mw',
                'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3846.569262372038!2d35.3101916751678!3d-15.399796885186882!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18d90570b4abdb5d%3A0x164984b729c090aa!2sZomba%20Central%20Hospital!5e0!3m2!1sen!2smw!4v1780406463759!5m2!1sen!2smw',
            ]
        );
    }
}
