<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function about() // Method baru untuk halaman about
    {
        $namaAplikasi = "Aplikasi Web Sekolah";
        $pengembang = "Faza Angga";
        $tahun = 2025;

        // Mengirim banyak variabel menggunakan fungsi compact()
        return view('about', compact('namaAplikasi', 'pengembang', 'tahun'));
    }
}
