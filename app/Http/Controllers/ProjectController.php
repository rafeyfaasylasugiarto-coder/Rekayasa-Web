<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project; // Panggil model Project

class ProjectController extends Controller
{
    public function profile()
    {
        $mahasiswa = [
            'nama' => 'Rafeyfa Asyla Sugiarto',
            'nim' => '123456789',
            'jurusan' => 'Sistem Informasi',
            'email' => 'emailkamu@unpam.ac.id',
        ];

        return view('page.profile', compact('mahasiswa'));
    }

    public function projects() 
    {
        // Mengambil data langsung dari database (menggunakan pagination agar rapi)
        $projects = Project::paginate(6); 

        return view('page.project', compact('projects'));
    }

    public function projectDetail($id)
    {
        // Mencari detail proyek berdasarkan ID dari database, jika tidak ada tampilkan 404
        $project = Project::findOrFail($id);

        return view('page.project-detail', compact('project'));
    }
}