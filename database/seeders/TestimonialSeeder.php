<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Hendra Wijaya',
                'company'     => 'PT Maju Bersama Tbk',
                'quote'       => 'Visio Techno berhasil mentransformasi sistem kami yang sudah usang menjadi platform cloud modern dalam waktu 4 bulan. Produktivitas tim meningkat 60% dan biaya operasional turun drastis. Luar biasa!',
                'rating'      => 5,
                'photo_url'   => 'https://ui-avatars.com/api/?name=Hendra+Wijaya&background=2E2D8F&color=fff&size=150',
            ],
            [
                'client_name' => 'Dr. Fitri Handayani',
                'company'     => 'RS Harapan Sehat Group',
                'quote'       => 'Sistem informasi rumah sakit yang dibangun Visio Techno sangat membantu operasional kami. Antrian pasien berkurang 40%, data rekam medis terintegrasi sempurna. Tim mereka sangat profesional.',
                'rating'      => 5,
                'photo_url'   => 'https://ui-avatars.com/api/?name=Fitri+Handayani&background=00AEEF&color=fff&size=150',
            ],
            [
                'client_name' => 'Reza Firmansyah',
                'company'     => 'StartupHub Indonesia',
                'quote'       => 'Kami memilih Visio Techno untuk mengembangkan MVP kami, dan keputusan itu sangat tepat. Mereka tidak hanya mengeksekusi spesifikasi teknis, tapi juga memberikan masukan strategis yang berharga.',
                'rating'      => 5,
                'photo_url'   => 'https://ui-avatars.com/api/?name=Reza+Firmansyah&background=1A1A2E&color=00AEEF&size=150',
            ],
            [
                'client_name' => 'Mega Sari Kusuma',
                'company'     => 'Retail Nusantara Corp',
                'quote'       => 'Platform IoT retail dari Visio Techno memberi kami visibilitas penuh terhadap perilaku pelanggan. Penjualan meningkat 35% dalam semester pertama implementasi. Investasi yang sangat menguntungkan.',
                'rating'      => 5,
                'photo_url'   => 'https://ui-avatars.com/api/?name=Mega+Sari&background=2E2D8F&color=fff&size=150',
            ],
            [
                'client_name' => 'Bagas Prasetyo',
                'company'     => 'LogiExpress Indonesia',
                'quote'       => 'Sistem manajemen logistik kami kini berjalan lebih efisien dengan solusi dari Visio Techno. Tracking real-time dan optimasi rute AI menghemat biaya bahan bakar hingga 25% per bulan.',
                'rating'      => 4,
                'photo_url'   => 'https://ui-avatars.com/api/?name=Bagas+Prasetyo&background=00AEEF&color=fff&size=150',
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name']], array_merge($t, ['is_active' => true]));
        }
    }
}
