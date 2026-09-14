<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            ['title' => 'Hospital Orientation', 'description' => 'Overview of patient care services and pathways at ZCH.', 'type' => 'Hospital Update', 'embed_url' => 'https://www.youtube.com/embed/tgbNymZ7vqY'],
            ['title' => 'Maternal & Child Awareness', 'description' => 'Community education for maternal and newborn health.', 'type' => 'Public Health', 'embed_url' => 'https://www.youtube.com/embed/ysz5S6PUM-U'],
            ['title' => 'Emergency Response Readiness', 'description' => 'Inside our emergency and ICU preparedness drills.', 'type' => 'Emergency', 'embed_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4'],
            ['title' => 'Diagnostic Services Spotlight', 'description' => 'How lab and imaging teams support faster diagnosis.', 'type' => 'Diagnostics', 'embed_url' => 'https://www.youtube.com/embed/jNQXAC9IVRw'],
        ];

        foreach ($videos as $index => $video) {
            Video::query()->updateOrCreate(
                ['title' => $video['title']],
                [...$video, 'order' => $index]
            );
        }
    }
}
