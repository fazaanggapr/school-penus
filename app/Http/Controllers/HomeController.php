<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        return view('home', [
            'total_students' => $totalStudents,
            'total_teachers' => $totalTeachers,
        ]); // Kita akan kembalikan view 'welcome' dulu
    }

    public function about() // Method baru untuk halaman About
    {
        return view('about');
    }

}