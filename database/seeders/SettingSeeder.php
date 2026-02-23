<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::factory()->count(5)->create();

        Setting::create([
            'name' => 'site_name',
            'value' => 'My Application',
        ]);

        Setting::create([
            'name' => 'admin_email',
            'value' => 'admin@example.com',
        ]);
    }
}
