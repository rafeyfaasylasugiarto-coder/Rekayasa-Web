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
                'image' => 'project1.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'E-commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indexing halaman web toko online',
                'teknologi'=> 'PHP & Google search console',
                'image' => 'project2.jpg',
                'status' => 'OTW'
            ],
            [
                'title' => 'Rest API untuk Aplikasi Mobile',
                'description' => 'Aplikasi API berbasis REST untuk mendukung aplikasi mobile, dengan fitur autentikasi dan manajemen data pengguna',
                'teknologi'=> 'PHP',
                'image' => 'project3.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Sistem Manajemen Inventaris',
                'description' => 'Aplikasi untuk melacak stok barang masuk dan keluar berbasis web',
                'teknologi'=> 'Laravel & MySQL',
                'image' => 'project4.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Aplikasi Kasir (POS) Cafe',
                'description' => 'Sistem point of sales untuk pencatatan transaksi penjualan makanan dan minuman',
                'teknologi'=> 'PHP & JavaScript',
                'image' => 'project5.jpg',
                'status' => 'OTW'
            ],
            [
                'title' => 'Web Portfolio Fotografi',
                'description' => 'Galeri online interaktif untuk memamerkan karya foto landscape dan portrait',
                'teknologi'=> 'Bootstrap & Tailwind',
                'image' => 'project6.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Sistem Pendaftaran Siswa Baru',
                'description' => 'Platform pendaftaran online terintegrasi untuk sekolah menengah',
                'teknologi'=> 'Laravel',
                'image' => 'project7.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Dashboard Analitik Penjualan',
                'description' => 'Visualisasi data grafik penjualan produk bulanan secara real-time',
                'teknologi'=> 'PHP & Chart.js',
                'image' => 'project8.jpg',
                'status' => 'OTW'
            ],
            [
                'title' => 'Aplikasi Pemesanan Tiket Bioskop',
                'description' => 'Sistem booking kursi bioskop dan pembayaran digital',
                'teknologi'=> 'Laravel & Midtrans API',
                'image' => 'project9.jpg',
                'status' => 'Selesai'
            ],
            [
                'title' => 'Blog Berita Teknologi',
                'description' => 'Portal berita informatif seputar perkembangan gadget dan software terbaru',
                'teknologi'=> 'Laravel & MySQL',
                'image' => 'project10.jpg',
                'status' => 'Selesai'
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}