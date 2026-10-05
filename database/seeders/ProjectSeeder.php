<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk pengelolaan data mahasiswa, jadwal kuliah, dan nilai perkuliahan',
                'teknologi'=> 'Laravel & Bootstrap',
                'image' => 'Project1.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'E-commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexing halaman web toko online',
                'teknologi'=> 'PHP & Google search console',
                'image' => 'Project2.jpg',
                'status' => 'OTW'
            ],
            [
                'title' => 'Rest API untuk Aplikasi Mobile',
                'description' => 'Aplikasi API berbasis REST untuk mendukung aplikasi mobile, dengan fitur autentikasi dan manajemen data pengguna',
                'teknologi'=> 'PHP',
                'image' => 'Project3.jpg',
                'status' => 'Selesai'
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}