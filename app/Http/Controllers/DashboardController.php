<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $namaAdmin = "Faza Angga"; // Contoh data 
        $jumlahSiswa = 150; // Contoh data
        $jumlahGuru = 15; // Contoh data
        return view('dashboard', compact(
            'namaAdmin',
            'jumlahSiswa',
            'jumlahGuru'
        ));
    }

}
