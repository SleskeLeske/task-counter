<?php

namespace Database\Seeders;

use App\Models\AdminInfo;
use App\Models\Theme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theme::create([
            'name' => 'Default',
            'description' => 'Default theme',
            'file_name' => 'default',
            'slug' => Str::slug('Default'),
            'is_active' => true,
            'is_protected' => false,
        ]);
    }
}
