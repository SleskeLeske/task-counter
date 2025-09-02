<?php

namespace Database\Seeders\Default;

use App\Models\Component;
use App\Models\Field;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TextSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $component = Component::create([
            'name' => 'Text',
            'is_active' => true,
            'file_name' => 'text',
            'sort_order' => 2,
            'theme_id' => Theme::DEFAULT_THEME_ID,
            'slug' => ensure_unique_slug('text', Component::class),
        ]);

        Field::create([
            'name' => 'Text',
            'type' => 'textarea',
            'component_id' => $component->id,
            'sort_order' => 1,
            'is_active' => true,
            'label' => 'Text',
        ]);
    }
}
