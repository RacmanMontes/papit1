<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('pass1234'), // choose a strong password
            'role' => 'admin', // if you have a 'role' column
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Admin user seeded successfully!');
    }
}
