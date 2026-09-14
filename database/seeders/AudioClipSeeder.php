<?php

namespace Database\Seeders;

use App\Models\AudioClip;
use Illuminate\Database\Seeder;

class AudioClipSeeder extends Seeder
{
    public function run(): void
    {
        $clips = [
            ['title' => 'From crisis to smile', 'narrator' => 'Grace M.', 'duration_label' => '2:15 min', 'category' => 'patient-voices', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', 'description' => 'Grace shares how pediatric care saved her daughter during a severe malaria crisis.'],
            ['title' => 'Maternity Moments', 'narrator' => 'Sr. Mary M.', 'duration_label' => '3:02 min', 'category' => 'staff-sessions', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', 'description' => 'Senior nurse Mary reflects on compassionate delivery care and healthy newborns.'],
            ['title' => 'Mind & Soul', 'narrator' => 'Counsellor Hastings', 'duration_label' => '2:48 min', 'category' => 'health-talks', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3', 'description' => 'Mental health support, stigma reduction, and recovery journeys at Zomba Central Hospital.'],
            ['title' => 'Second Chance After Surgery', 'narrator' => 'John P.', 'duration_label' => '2:30 min', 'category' => 'patient-voices', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3', 'description' => 'John narrates his surgery recovery and the post-op care he received from the surgical ward.'],
            ['title' => 'Living Well with Diabetes', 'narrator' => 'Health Ed. Thandi', 'duration_label' => '3:15 min', 'category' => 'health-talks', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3', 'description' => 'Practical nutrition tips and chronic care guidance for patients living with diabetes.'],
            ['title' => 'Reaching Remote Villages', 'narrator' => 'Outreach Team', 'duration_label' => '2:55 min', 'category' => 'staff-sessions', 'audio_file' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3', 'description' => 'Hear from our outreach lead about vaccine drives and preventive care in rural communities.'],
        ];

        foreach ($clips as $index => $clip) {
            AudioClip::query()->updateOrCreate(
                ['title' => $clip['title']],
                [...$clip, 'order' => $index]
            );
        }
    }
}
