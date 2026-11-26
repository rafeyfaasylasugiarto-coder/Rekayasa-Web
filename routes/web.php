<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

// ==========================
// FRONTEND ROUTES
// ==========================

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
})->name('home');

// Halaman Profile
Route::get('/profile', [ProjectController::class, 'profile'])->name('profile');

// Halaman Projects
Route::get('/project', [ProjectController::class, 'projects'])->name('projects');

// Halaman Detail Project
Route::get('/project/{id}', [ProjectController::class, 'projectDetail'])->name('project.detail');

// Halaman About
Route::get('/about', function () {
    return view('page.about');
})->name('about');


// ==========================
// ADMIN AUTH ROUTES (Login & Logout)
// ==========================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


// ==========================
// ADMIN DASHBOARD & CRUD ROUTES
// ==========================
Route::prefix('admin')->group(function () {
    // Halaman Utama Admin (Dashboard)
    Route::get('/', function () {
        return view('admin.home');
    })->name('admin_dashboard');

    // Alternatif Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.template');
    })->name('admin.dashboard');

    // Route Export/Cetak PDF Projects
    Route::get('/project/pdf', [AdminProjectController::class, 'cetakPdf'])->name('admin.pdf');

    // Resource CRUD untuk Admin Project
    Route::resource('projects', AdminProjectController::class);

    // Halaman Users Admin
    Route::get('/users', [UserController::class, 'viewUsers'])->name('admin.users');
});