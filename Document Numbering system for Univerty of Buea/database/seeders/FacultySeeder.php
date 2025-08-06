<?php

namespace Database\Seeders;

use App\Models\Faculty;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faculty::create(['name' => 'Science', 'code' => 'FS']);
        Faculty::create(['name' => 'Arts', 'code' => 'FA']);
        Faculty::create(['name' => 'Social And Management  Sciences', 'code' => 'SMS']);
        Faculty::create(['name' => 'Laws And Political Science', 'code' => 'LPS']);
        Faculty::create(['name' => 'Education', 'code' => 'FE']);
        Faculty::create(['name' => 'Law And Science', 'code' => 'LS']);
        Faculty::create(['name' => 'Agriculture And Veterinary Medicine', 'code' => 'AVM']);

        
    }
}
