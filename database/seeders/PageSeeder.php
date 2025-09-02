<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create([
            'name' => 'Home',
            'description' => 'Home page',
            'slug' => 'home',
            'is_active' => true,
            'is_home' => true,
            'is_protected' => false,
            'theme_id' => Theme::first()->id,
        ]);

        Page::create([
            'name' => 'Contact us',
            'description' => 'Contact us page',
            'slug' => 'contact-us',
            'is_active' => true,
            'is_home' => false,
            'is_protected' => false,
            'theme_id' => Theme::first()->id,
        ]);

        Page::create([
            'name' => 'About us',
            'description' => 'About us page',
            'slug' => 'about-us',
            'is_active' => true,
            'is_home' => false,
            'is_protected' => false,
            'theme_id' => Theme::first()->id,
        ]);

        Page::create([
            'name' => 'Privacy Policy',
            'description' => 'Privacy Policy page',
            'slug' => 'privacy-policy',
            'is_active' => true,
            'is_home' => false,
            'is_protected' => false,
            'theme_id' => Theme::first()->id,
        ]);

        Page::create([
            'name' => 'Terms of Service',
            'description' => 'Terms of Service page',
            'slug' => 'terms-of-service',
            'is_active' => true,
            'is_home' => false,
            'is_protected' => false,
            'theme_id' => Theme::first()->id,
        ]);
    }
}
