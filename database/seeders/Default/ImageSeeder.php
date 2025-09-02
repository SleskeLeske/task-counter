<?php

namespace Database\Seeders\Default;

use App\Models\Component;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $component = Component::create([
            'name' => 'Image',
            'is_active' => true,
            'file_name' => 'image',
            'sort_order' => 1,
            'theme_id' => Theme::DEFAULT_THEME_ID,
            'slug' => ensure_unique_slug('image', Component::class),
        ]);
    }
}
