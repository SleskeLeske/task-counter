<?php

namespace Database\Seeders;

use App\Enums\UniversalType;
use App\Models\Universal;
use App\Models\UniversalItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UniversalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $universal = Universal::create([
            'type' => UniversalType::MENU,
            'name' => 'Header',
            'description' => 'The site header, typically containing the logo and navigation links.',
        ]);

        UniversalItem::create([
            'name' => 'Home',
            'description' => 'Link to the home page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => '',
            'target' => '_self',
            'position' => 'top',
            'universal_id' => $universal->id,
        ]);
        UniversalItem::create([
            'name' => 'About Us',
            'description' => 'Link to the about us page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => 'about-us',
            'target' => '_self',
            'universal_id' => $universal->id,
        ]);

        UniversalItem::create([
            'name' => 'Contact',
            'description' => 'Link to the contact page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => 'contact-us',
            'target' => '_self',
            'universal_id' => $universal->id,
        ]);

        $universal = Universal::create([
            'type' => UniversalType::MENU,
            'name' => 'Footer',
            'description' => 'The site footer, typically containing copyright and additional links.',
        ]);

        UniversalItem::create([
            'name' => 'Privacy Policy',
            'description' => 'Link to the privacy policy page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => '/privacy',
            'target' => '_self',
            'universal_id' => $universal->id,
        ]);

        UniversalItem::create([
            'name' => 'Terms of Service',
            'description' => 'Link to the terms of service page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => '/terms',
            'target' => '_self',
            'universal_id' => $universal->id,
        ]);

        UniversalItem::create([
            'name' => 'Contact Us',
            'description' => 'Link to the contact us page.',
            'type' => UniversalType::INTERNAL_LINK,
            'link' => '/contact',
            'target' => '_self',
            'universal_id' => $universal->id,
        ]);

        Universal::create([
            'type' => UniversalType::KEYVALUE,
            'name' => 'Social Media',
            'description' => 'Links to social media profiles.',
            'content' => json_encode([
                'facebook' => 'https://www.facebook.com',
                'twitter' => 'https://www.twitter.com',
                'instagram' => 'https://www.instagram.com',
            ]),
        ]);
    }
}
