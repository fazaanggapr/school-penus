<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student; // Baris ini penting! Memanggil Model Student
use App\Models\SchoolClass; 

class StudentController extends Controller
{
    /**
     * Metode untuk menampilkan semua data siswa.
     * Ini adalah aksi untuk operasi 'Read'.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }
    /**
     * Metode untuk menampilkan form penambahan data siswa.
     * Ini adalah bagian dari operasi 'Create'.
     */
public function create()
{
    $classes = SchoolClass::all();
    return view('students.create', compact('classes'));
}


    /**
     * Metode untuk menyimpan data baru yang dikirim dari form.
     * Ini adalah bagian dari operasi 'Create'.
     */
    public function store(Request $request)
{
    $request->validate([
        'nis' => 'required|unique:students',
        'nama' => 'required',
        'school_class_id' => 'required',
        'tanggal_lahir' => 'required|date',
        'gender' => 'required|in:L,P',
        'alamat' => 'required',
        'email' => 'required|email|unique:students',
    ]);

    Student::create($request->only([
        'nis', 'nama', 'school_class_id', 'tanggal_lahir', 'gender', 'alamat', 'email'
    ]));

    return redirect('/students')->with('success', 'Data siswa berhasil ditambahkan!');
}

    /**
     * Metode untuk menampilkan form pengeditan data siswa.
     * Ini adalah bagian dari operasi 'Update'.
     */
public function edit(Student $student)
{
    $classes = SchoolClass::all();
    return view('students.edit', compact('student', 'classes'));
}
    /**
     * Metode untuk memperbarui data yang sudah ada.
     * Ini adalah bagian dari operasi 'Update'.
     */
    public function update(Request $request, Student $student)
    {
        $student->update($request->all());
        return redirect('/students')->with('success', 'Data siswa berhasil 
diperbarui!');
    }
    /**
     * Metode untuk menghapus data siswa.
     * Ini adalah operasi 'Delete'.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students')->with('success', 'Data siswa berhasil 
dihapus!');
    }
}

