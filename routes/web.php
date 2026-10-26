<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;


// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
});

// Halaman Profile (Sekarang mengarah ke MahasiswaController)
Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');


// Halaman About
Route::get('/about', function () {
    return view('page.about');
});

// Halaman Mahasiswa (via Controller)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);





Route::get('/', function () {
    return view('admin.dashboard');
});