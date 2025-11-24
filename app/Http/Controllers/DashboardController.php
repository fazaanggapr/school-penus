<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Umum
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalClasses = SchoolClass::count();
        $totalJurusans = Jurusan::count();

        // 2. Data Terbaru
        $latestStudents = Student::with('schoolClass.jurusan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $latestTeachers = Teacher::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 3. Data untuk Grafik "Jumlah Siswa per Jurusan"
        $jurusanData = Jurusan::all();
        $chartLabels = [];
        $chartData = [];

        foreach ($jurusanData as $jurusan) {
            $chartLabels[] = $jurusan->name;

            // simpan hasil count ke variabel
            $studentCount = Student::whereHas('schoolClass', function ($query) use ($jurusan) {
                $query->where('jurusan_id', $jurusan->id);
            })->count();

            // tambahkan sekali ke array
            $chartData[] = $studentCount;
        }

        return view('dashboard', [
            'totalStudents' => $totalStudents,
            'totalTeachers' => $totalTeachers,
            'totalClasses' => $totalClasses,
            'totalJurusans' => $totalJurusans,
            'latestStudents' => $latestStudents,
            'latestTeachers' => $latestTeachers,
            'chartLabels' => json_encode($chartLabels),
            'chartData' => json_encode($chartData),
        ]);
    }
}
