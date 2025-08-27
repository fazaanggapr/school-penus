<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda.
| Route::resource akan membuat rute untuk 7 aksi CRUD:
| - index, create, store, show, edit, update, destroy
|
*/
// Rute untuk mengelola data siswa
Route::resource('students', StudentController::class);
// Rute untuk mengelola data guru
Route::resource('teachers', TeacherController::class);