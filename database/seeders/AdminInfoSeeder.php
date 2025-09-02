<?php

namespace Database\Seeders;

use App\Models\AdminInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdminInfo::create([
            'name' => 'Heine Vidme',
            'hero_image' => 'hero_image.jpg',
            'hero_title' => 'Hero Title',
            'hero_subtitle' => 'Hero Subtitle',
            'instagram' => 'https://instagram.com',
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://twitter.com',
            'linkedin' => 'https://linkedin.com',
            'github' => 'https://github.com',
            'email' => 'h.vidme@gmail.com',
            'phone' => '12345678',
            'address' => '1234 Address',
            'about_title' => 'About Title',
            'about_description' => 'About Description',
            'about_image' => 'about_image.jpg',
        ]);
    }
}
