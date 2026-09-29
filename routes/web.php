<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
});

// Halaman Profile
Route::get('/profile', function () {
    $mahasiswa = [
        'nama'    => 'Rafeyfa Asyla Sugiarto',
        'nim'     => '1234567',
        'jurusan' => 'Sistem Informasi',
        'kampus'  => 'Universitas Pamulang'
    ];
    return view('mahasiswa', compact('mahasiswa'));
});

// Halaman About
Route::get('/about', function () {
    return view('page.about');
});