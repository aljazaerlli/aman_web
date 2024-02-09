<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpertsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('experts')->insert([
            'name' => 'John Doe',
            'email' => 'johtn@example.com',
            'password' => bcrypt('password123'),
            'years_of_experience' => 5,
            'education' => 'Ph.D. in Computer Science',
            'rate' => 50.00,
            'specialization' => json_encode(['anxiety', 'depression', 'trauma', 'anger management']),
            'speaks' => 'English',
            'image' => 'path/to/image.jpg', // Replace with the actual path
        ]);
    }
}
