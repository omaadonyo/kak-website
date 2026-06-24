<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PageSectionSeeder::class,
            PostSeeder::class,
            MediaSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
