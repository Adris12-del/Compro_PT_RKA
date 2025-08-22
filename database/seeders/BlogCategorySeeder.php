<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run()
    {
        BlogCategory::create([
            'nama' => 'Berita',
            'slug' => 'berita',
            'deskripsi' => 'Berita terkini perusahaan',
            'warna' => '#007bff',
            'urutan' => 1,
            'status' => 'aktif',
        ]);

        BlogCategory::create([
            'nama' => 'Tutorial',
            'slug' => 'tutorial',
            'deskripsi' => 'Tutorial dan panduan',
            'warna' => '#007bff',
            'urutan' => 2,
            'status' => 'aktif',
        ]);

        BlogCategory::create([
            'nama' => 'Tips',
            'slug' => 'tips',
            'deskripsi' => 'Tips dan trik berguna',
            'warna' => '#007bff',
            'urutan' => 3,
            'status' => 'aktif',
        ]);
    }
}