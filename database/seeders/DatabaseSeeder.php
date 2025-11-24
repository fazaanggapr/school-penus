<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\JurusanSeeder;
use Database\Seeders\SchoolClassSeeder;
use Database\Seeders\TeacherSeeder;
use Database\Seeders\StudentSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JurusanSeeder::class,
            SchoolClassSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
        ]);
    }
}
