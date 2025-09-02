<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(UserSeeder::class);
        $this->call(AdminInfoSeeder::class);
        $this->call(ThemeSeeder::class);
        $this->call(ComponentSeeder::class);
        $this->call(PageSeeder::class);
        $this->call(UniversalSeeder::class);
        $this->call(CourseSeeder::class);
    }
}
