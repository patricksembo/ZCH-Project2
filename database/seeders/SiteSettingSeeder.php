<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Site Settings',
                'header_logo' => 'images/logoAQ.png',
                'footer_logo' => 'images/logo4.png',
                'footer_about_text' => 'Leading the way in medical excellence. Trusted by the community for over 50 years. We are committed to providing quality healthcare services to all.',
                'address' => 'Zomba Central Hospital, P.O Box 21, Zomba, Malawi Eastern Africa',
                'email' => 'zch@zomba.mw',
                'emergency_phone' => '999',
                'toll_free_phone' => '+265 (0) 887 682 856',
                'ombudsman_phone' => '+265 (0) 887 682 856 (Toll Free)',
                'ombudsman_email' => 'zchombudsman@gmail.com',
                'facebook_url' => 'https://facebook.com/themefisher',
                'twitter_url' => 'https://twitter.com/themefisher',
                'instagram_url' => 'https://instagram.com/themefisher',
                'github_url' => 'https://github.com/themefisher',
                'copyright_text' => '© Copyright 2026. Designed & Developed by Dep. of E-Government',
            ]
        );
    }
}
