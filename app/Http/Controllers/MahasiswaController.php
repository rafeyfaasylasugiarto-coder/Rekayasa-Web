<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '123456789',
            'nama' => 'rafeyfa',
            'jurusan' => 'SI',
            'kampus' => 'unpam viktor',
            'email' => 'rara@gmail.com',
            'status' => 'aktif',
        ];

        // return response()->json('mahasiswa');
        return view ('mahasiswa', compact('mahasiswa'));
    }
}
