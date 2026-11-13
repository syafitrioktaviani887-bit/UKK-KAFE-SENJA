<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
        ['email' => 'manager@cafesenja.com'],
        [
            'name' => 'Manager',
            'password' => Hash::make('Manager123'),
            'role' => 'manager',
            'created_at' => now(),
            'updated_at' => now(),
        ]
        );

        DB::table('users')->updateOrInsert(
        ['email' => 'kasir@cafesenja.com'],
        [
            'name' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
            'created_at' => now(),
            'updated_at' => now(),
        ]
        );
        //
    }
}
