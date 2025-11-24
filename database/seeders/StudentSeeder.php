<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 20; $i++) {
            DB::table('students')->insert([
                'nis' => $faker->unique()->numberBetween(100000000, 999999999),
                'nama' => $faker->name,
                'tanggal_lahir' => $faker->date('Y-m-d'),
                'gender' => $faker->randomElement(['Laki-laki', 'Perempuan']),
                'alamat' => $faker->address,
                'email' => $faker->unique()->safeEmail,
                'school_class_id' => $faker->numberBetween(1, 5), // Baris ini memastikan setiap siswa punya kelas
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
