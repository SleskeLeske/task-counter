<?php

namespace Database\Seeders;

use App\Models\AdminInfo;
use App\Models\Component;
use App\Models\Field;
use App\Models\Theme;
use Database\Seeders\Default\HeroSeeder;
use Database\Seeders\Default\ImageSeeder;
use Database\Seeders\Default\TestSeeder;
use Database\Seeders\Default\TextSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComponentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*DEFAULT THEME*/
        $this->call(HeroSeeder::class);
        $this->call(TextSeeder::class);
        $this->call(ImageSeeder::class);
        $this->call(TestSeeder::class);
    }
}
