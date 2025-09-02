<?php

namespace Database\Seeders\Default;

use App\Models\Component;
use App\Models\Field;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $component = Component::create([
            'name' => 'Hero',
            'is_active' => true,
            'file_name' => 'hero',
            'sort_order' => 1,
            'label' => 'Hero',
            'theme_id' => Theme::DEFAULT_THEME_ID,
            'slug' => ensure_unique_slug('hero', Component::class),
        ]);

        Field::create([
            'name' => 'title',
            'type' => 'text',
            'component_id' => $component->id,
            'sort_order' => 1,
            'is_active' => true,
            'label' => 'Title',
        ]);

        Field::create([
            'name' => 'subtitle',
            'type' => 'text',
            'component_id' => $component->id,
            'sort_order' => 2,
            'is_active' => true,
            'label' => 'Subtitle',
        ]);

        Field::create([
            'name' => 'image',
            'type' => 'image',
            'component_id' => $component->id,
            'sort_order' => 3,
            'is_active' => true,
            'label' => 'Image',
        ]);

        Field::create([
            'name' => 'button_text',
            'type' => 'text',
            'component_id' => $component->id,
            'sort_order' => 4,
            'is_active' => true,
            'label' => 'Button Text',
        ]);

        Field::create([
            'name' => 'button_link',
            'type' => 'text',
            'component_id' => $component->id,
            'sort_order' => 5,
            'is_active' => true,
            'label' => 'Button Link',
        ]);
    }
}
