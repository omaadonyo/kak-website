<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Kak Technical Services',
            'site_description' => 'Professional handyman services in Kampala, Uganda. Plumbing, Electricals, Carpentry, Civil Works, Painting, Tiling, Roofing & Landscaping.',
            'primary_color' => '#DC2626',
            'secondary_color' => '#1E3A5F',
            'font_family' => 'Inter',
            'footer_copyright' => '© 2026 Kak Technical Services Ltd. All rights reserved.',
            'footer_description' => 'Your trusted handyman services company in Kampala, Uganda. Quality workmanship guaranteed.',
            'address' => 'Plot 6 Vubya Road, Kampala, Uganda',
            'phone' => '+256 (0)752 691 098',
            'email' => 'info@kaktechnical.co.ug',
            'working_hours' => 'Mon - Fri: 8:00 AM - 6:00 PM | Sat: 8:00 AM - 2:00 PM | Emergency: 24/7',
            'social_facebook' => 'https://facebook.com/kaktechnical',
            'social_twitter' => 'https://x.com/kaktechnical',
            'social_linkedin' => 'https://linkedin.com/company/kaktechnical',
            'social_tiktok' => 'https://tiktok.com/@kaktechnical',
            'og_image_id' => null,
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}
