<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (User::first() == null) {
            //create initial admin user
            $adminUser = User::create([
                'name' => 'Digisol Admin',
                'email' => 'admin@digisol.no',
                'password' => Hash::make('eqvQ,80_N08_'),
                'is_super_admin' => 1,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);



            $token = $adminUser->createToken('Admin Token');

            $adminUser->personal_access_token = $token->plainTextToken;

            $adminUser->save();

            //create test user
            User::create([
                'name' => 'Test User',
                'email' => 'test@digisol.no',
                'password' => Hash::make('eqvQ,80_N08_'),
                'is_super_admin' => 0,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
