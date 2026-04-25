<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'       => 'SiapKerja — Platform Rekrutmen AI',
                'description' => 'Platform rekrutmen berbasis AI yang mencocokkan kandidat dengan lowongan kerja secara cerdas. Menggunakan NLP untuk screening CV otomatis dengan akurasi 94%.',
                'category'    => 'AI',
                'image_url'   => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                'link'        => 'https://siapkerja.id',
                'order'       => 1,
            ],
            [
                'title'       => 'CloudMed — Sistem Informasi Rumah Sakit',
                'description' => 'Sistem manajemen rumah sakit terintegrasi berbasis cloud yang melayani 15 rumah sakit di seluruh Indonesia dengan lebih dari 2 juta transaksi per bulan.',
                'category'    => 'Cloud',
                'image_url'   => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80',
                'link'        => '#',
                'order'       => 2,
            ],
            [
                'title'       => 'TaniPintar — AgriTech Mobile App',
                'description' => 'Aplikasi mobile untuk petani Indonesia yang menyediakan analisis tanah berbasis AI, prediksi cuaca hyperlokal, dan marketplace produk pertanian.',
                'category'    => 'Mobile',
                'image_url'   => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&q=80',
                'link'        => '#',
                'order'       => 3,
            ],
            [
                'title'       => 'FinTrack — Dashboard Keuangan Enterprise',
                'description' => 'Aplikasi web enterprise untuk monitoring keuangan real-time, pelaporan otomatis, dan analitik bisnis untuk korporasi menengah-besar.',
                'category'    => 'Web App',
                'image_url'   => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
                'link'        => '#',
                'order'       => 4,
            ],
            [
                'title'       => 'SmartRetail — IoT & Analytics Platform',
                'description' => 'Platform IoT untuk retail modern yang mengintegrasikan sensor in-store, analitik customer behavior, dan manajemen inventori otomatis.',
                'category'    => 'AI',
                'image_url'   => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&q=80',
                'link'        => '#',
                'order'       => 5,
            ],
            [
                'title'       => 'LogiTrack — Sistem Manajemen Logistik',
                'description' => 'Solusi end-to-end untuk manajemen rantai pasokan, tracking pengiriman real-time, dan optimasi rute berbasis algoritma AI.',
                'category'    => 'Web App',
                'image_url'   => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800&q=80',
                'link'        => '#',
                'order'       => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], array_merge($project, ['is_active' => true]));
        }
    }
}
