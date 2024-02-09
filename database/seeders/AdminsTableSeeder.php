<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->insert([
            'name' => 'Sample Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('99669473'), // Using bcrypt to hash the password
            'role' => 'admin',
        ]);
    }
}
