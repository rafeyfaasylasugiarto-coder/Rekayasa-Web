<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', function () {
    $mahasiswa = [
        'nama'   => 'Rafeyfa Asyla Sugiarto',
        'nim'    => '1234567',
        'prodi'  => 'Sistem Informasi',
        'kampus' => 'Universitas Pamulang'
    ];
    return view('page.profile', compact('mahasiswa'));
});



// Halaman About
Route::get('/about', function () {
    return view('page.about');
});

