<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Student::factory()->count(30)->create();
        User::factory()->count(50)->create();

    }
}
