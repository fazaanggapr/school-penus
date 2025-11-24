<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AuthController;

// Rute Publik untuk autentikasi API. Siapa saja boleh mengakses ini. 
Route::post('/login', [AuthController::class, 'login']);

// Grup Rute yang WAJIB menggunakan token (dijaga oleh Satpam Sanctum) 
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('students', StudentController::class);
    // Nanti rute guru, kelas, dll juga bisa dimasukkan ke sini 
});