<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'max_books_allowed', 'value' => '5'],
            ['key' => 'duration_per_100_page', 'value' => '14'],
            ['key' => 'price_rated_to_cost', 'value' => '0.1'],
            // 🔹 Brand
            ['key' => 'site_name', 'value' => 'Inspiration Library'],
            ['key' => 'site_description', 'value' => 'Lorem ipsum dolor sit amet, adipiscing elit, sed do eiusmod tempor incididunt.'],

            // 🔹 Contact
            ['key' => 'contact_phone', 'value' => '+963 11 123 4567'],
            ['key' => 'contact_email', 'value' => 'info@inspiration-library.com'],

            // 🔹 Social Media
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/inspiration-library'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/inspiration-library'],
            ['key' => 'whatsapp_url', 'value' => 'https://wa.me/963111234567'],
            ['key' => 'support_email_url', 'value' => 'mailto:info@inspiration-library.com'],

            // 🔹 Footer Copyright
            ['key' => 'footer_copyright', 'value' => 'Inspiration Library. All rights reserved 2026©'],

        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
