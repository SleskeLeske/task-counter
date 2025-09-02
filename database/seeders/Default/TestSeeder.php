<?php

namespace Database\Seeders\Default;

use App\Models\Component;
use App\Models\Field;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $component = Component::create([
            'name' => 'Test komponent',
            'is_active' => true,
            'file_name' => 'test_component',
            'sort_order' => 1,
            'theme_id' => Theme::DEFAULT_THEME_ID,
            'slug' => ensure_unique_slug('test-komponent', Component::class),
        ]);

        foreach (Field::types() as $key => $type) {

            Field::create([
                'name' => $type,
                'type' => $key,
                'component_id' => $component->id,
                'sort_order' => 1,
                'is_active' => true,
                'label' => ucfirst($type),
            ]);
        }
    }
}
