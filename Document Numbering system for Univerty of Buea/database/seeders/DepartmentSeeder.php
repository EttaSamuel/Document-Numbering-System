<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scienceFaculty = Faculty::where('code', 'FS')->first();
        Department::create(['name' => 'Computer Science', 'code' => 'CSC', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Biology', 'code' => 'BIO', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Biochemistry And Molecular Biology', 'code' => 'BCH', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Botany And Plant Physiology', 'code' => 'BOT', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Chemistry', 'code' => 'CHM', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Microbiology And Parasitology', 'code' => 'MCB', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Physics', 'code' => 'PHY', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Geology', 'code' => 'GLY', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Mathematics', 'code' => 'MAT', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Zoology And Animal Physiology', 'code' => 'ZOO', 'faculty_id' => $scienceFaculty->id]);
        Department::create(['name' => 'Environmental Science', 'code' => 'ENV', 'faculty_id' => $scienceFaculty->id]);

        $artsFaculty = Faculty::where('code', 'FA')->first();
        Department::create(['name' => 'History', 'code' => 'HIS', 'faculty_id' => $artsFaculty->id]);
        Department::create(['name' => 'English', 'code' => 'ENG', 'faculty_id' => $artsFaculty->id]);
        Department::create(['name' => 'French', 'code' => 'FRE', 'faculty_id' => $artsFaculty->id]);
        Department::create(['name' => 'Linguistics', 'code' => 'LIN', 'faculty_id' => $artsFaculty->id]);

        $socialManagementFaculty = Faculty::where('code', 'SMS')->first();
        Department::create(['name' => 'Accounting', 'code' => 'ACC', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Economics', 'code' => 'ECN', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Management Science', 'code' => 'MGS', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Banking And Finance', 'code' => 'FIN', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Geography', 'code' => 'GEO', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Journalism And Mass Communication', 'code' => 'JMC', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Sociology And Anthropology', 'code' => 'SOC', 'faculty_id' => $socialManagementFaculty->id]);
        Department::create(['name' => 'Women And Gender Studies', 'code' => 'WSP', 'faculty_id' => $socialManagementFaculty->id]);

        $lawAndPoliticalFaculty = Faculty::where('code', 'LPS')->first();
        Department::create(['name' => 'International Relations And Conflicts Resolution', 'code' => 'IRC', 'faculty_id' => $lawAndPoliticalFaculty->id]);
        Department::create(['name' => 'English Law', 'code' => 'LAW', 'faculty_id' => $lawAndPoliticalFaculty->id]);
        Department::create(['name' => 'Public Administration', 'code' => 'PUB', 'faculty_id' => $lawAndPoliticalFaculty->id]);
        Department::create(['name' => 'French Private Law', 'code' => 'FPL', 'faculty_id' => $lawAndPoliticalFaculty->id]);
        Department::create(['name' => 'Public Law', 'code' => 'PUL', 'faculty_id' => $lawAndPoliticalFaculty->id]);

        $educationFaculty = Faculty::where('code', 'FE')->first();
        Department::create(['name' => 'Curriculum Studies And Teaching', 'code' => 'CST', 'faculty_id' => $educationFaculty->id]);
        Department::create(['name' => 'Educational Foundations And Administration', 'code' => 'EFA', 'faculty_id' => $educationFaculty->id]);
        Department::create(['name' => 'Educational Pschology', 'code' => 'EPY', 'faculty_id' => $educationFaculty->id]);

        $lawAndScienceFaculty = Faculty::where('code', 'LS')->first();
        Department::create(['name' => 'Political Science', 'code' => 'POS', 'faculty_id' => $lawAndScienceFaculty->id]);

        $agriVetMedFaculty = Faculty::where('code', 'AVM')->first();
        Department::create(['name' => 'Agricultural Economics And Agribusiness', 'code' => 'AEB', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Agronomic And Applied Molecular Science', 'code' => 'AGR', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Animal Science', 'code' => 'ANS', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Fisheries And Aquatic Resources Management', 'code' => 'FIS', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Food Science And Technology', 'code' => 'FST', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Forestory And Wildlife', 'code' => 'FOR', 'faculty_id' => $agriVetMedFaculty->id]);
        Department::create(['name' => 'Veterinary Medicine', 'code' => 'DVM', 'faculty_id' => $agriVetMedFaculty->id]);

        
    }
}
