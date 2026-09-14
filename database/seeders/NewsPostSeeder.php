<?php

namespace Database\Seeders;

use App\Models\NewsPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['title' => 'Doctors seeks refurbishes maternity HDU at Zomba Central Hospital', 'byline' => 'Featured article / Zomba Central Hospital', 'published_at' => '2026-05-30', 'featured_image' => 'images/news/news2.jpg', 'excerpt' => 'Standard Bank plc has today handed over a refurbished maternity wing high dependency unit (HDU) at Zomba Central Hospital. The bank has spent K210 million in renovating the HDU into a six-bed unit with equipment for monitoring mothers and babies.'],
            ['title' => 'Standard Bank refurbishes maternity HDU at Zomba Central Hospital', 'byline' => 'Featured article / Zomba Central Hospital', 'published_at' => '2026-05-25', 'featured_image' => 'images/news/news1.jpg', 'excerpt' => 'Standard Bank plc has today handed over a refurbished maternity wing high dependency unit (HDU) at Zomba Central Hospital. The bank has spent K210 million in renovating the HDU into a six-bed unit with equipment for monitoring mothers and babies.'],
            ['title' => 'To support patients recovery and improve their experiences of care.', 'byline' => 'By James Anderson / 08 January 2020', 'published_at' => '2020-01-08', 'featured_image' => 'images/blog/5a.jpg', 'excerpt' => 'Quisque velit nisi, pretium ut lacinia in, elementum id enim. Donec sollicitudin molestie malesuada. Nulla porttitor accumsan tincidunt. Quisque velit nisi, pretium ut lacinia in, elementum id enim.'],
            ['title' => 'A lesson in Surgery Preparedness - From Hurricane Season', 'byline' => 'By Garry Moe / 12 January 2020', 'published_at' => '2020-01-12', 'featured_image' => 'images/blog/6a.jpg', 'excerpt' => 'Sed porttitor lectus nibh. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Quisque velit nisi, pretium ut lacinia in, elementum id enim. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.'],
            ['title' => 'A lesson in Surgery Preparedness - From Hurricane Season (Part 2)', 'byline' => 'By Garry Moe / 12 January 2020', 'published_at' => '2020-01-13', 'featured_image' => 'images/blog/7a.jpg', 'excerpt' => 'Sed porttitor lectus nibh. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Quisque velit nisi, pretium ut lacinia in, elementum id enim. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi.'],
            ['title' => 'To support patients recovery and improve their experiences of care (Follow-up)', 'byline' => 'By Luis Morris / 25 January 2020', 'published_at' => '2020-01-25', 'featured_image' => 'images/blog/8a.jpg', 'excerpt' => 'Proin eget tortor risus. Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus. Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Vivamus suscipit tortor eget felis porttitor volutpat.'],
        ];

        foreach ($posts as $index => $post) {
            NewsPost::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    ...$post,
                    'slug' => Str::slug($post['title']),
                    'body' => $post['excerpt'],
                    'is_featured' => $index === 0,
                ]
            );
        }
    }
}
