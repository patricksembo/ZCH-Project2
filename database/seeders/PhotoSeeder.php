<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            ['title' => 'Facility 01', 'description' => 'A closer look at one of the hospital spaces that supports daily patient care and service delivery.', 'image' => 'images/gallery/gallery-01a.jpg'],
            ['title' => 'Facility 02', 'description' => 'A gallery view highlighting infrastructure and surroundings across the Zomba Central Hospital campus.', 'image' => 'images/gallery/gallery-02a1.jpg'],
            ['title' => 'Facility 03', 'description' => 'Visual moments from our clinical environment, showing the spaces where services are delivered.', 'image' => 'images/gallery/gallery-03a1.jpg', 'full_image' => 'images/gallery/gallery-03a.jpg'],
            ['title' => 'Facility 04', 'description' => 'A snapshot of hospital infrastructure that reflects our commitment to care, safety, and access.', 'image' => 'images/gallery/gallery-04a1.jpg'],
            ['title' => 'Facility 05', 'description' => 'Images that capture more of the hospital environment, facilities, and day-to-day care settings.', 'image' => 'images/gallery/gallery-07a.jpg', 'full_image' => 'images/gallery/gallery-05a.jpg'],
            ['title' => 'Facility 06', 'description' => 'Another selected view from the hospital showing service areas and facility presentation.', 'image' => 'images/gallery/gallery-06a.jpg'],
        ];

        foreach ($photos as $index => $photo) {
            Photo::query()->updateOrCreate(
                ['title' => $photo['title']],
                [...$photo, 'order' => $index]
            );
        }
    }
}
