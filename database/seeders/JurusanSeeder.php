<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::create(['name' => 'Rekayasa Perangkat Lunak']);
        Jurusan::create(['name' => 'Desain Komunikasi Visual']);
        Jurusan::create(['name' => 'Teknik Komputer dan Jaringan']);
        Jurusan::create(['name' => 'Teknik Otomasi Industri']);
        Jurusan::create(['name' => 'Layanan Perbankan']);
    }
}
