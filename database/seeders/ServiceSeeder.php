<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'       => 'Custom Software Development',
                'description' => 'Kami membangun aplikasi web dan enterprise yang scalable, aman, dan berkinerja tinggi sesuai kebutuhan bisnis Anda. Dari sistem ERP hingga platform e-commerce, kami hadir sebagai mitra teknologi jangka panjang.',
                'icon'        => 'code-bracket',
                'order'       => 1,
            ],
            [
                'title'       => 'Cloud Infrastructure & DevOps',
                'description' => 'Optimasi infrastruktur cloud Anda dengan arsitektur AWS, GCP, dan Azure yang handal. Implementasi CI/CD, containerisasi Docker/Kubernetes, dan monitoring real-time untuk uptime maksimal.',
                'icon'        => 'cloud',
                'order'       => 2,
            ],
            [
                'title'       => 'AI & Machine Learning',
                'description' => 'Manfaatkan kecerdasan buatan untuk mengotomasi proses bisnis, analitik prediktif, computer vision, dan NLP. Kami merancang solusi AI yang langsung memberikan nilai bisnis nyata.',
                'icon'        => 'cpu-chip',
                'order'       => 3,
            ],
            [
                'title'       => 'Mobile App Development',
                'description' => 'Pengembangan aplikasi iOS dan Android dengan React Native dan Flutter untuk pengalaman pengguna yang mulus di semua platform. Dari prototipe hingga aplikasi production siap pakai.',
                'icon'        => 'device-phone-mobile',
                'order'       => 4,
            ],
            [
                'title'       => 'UI/UX Design',
                'description' => 'Desain antarmuka yang intuitif dan estetis berdasarkan riset pengguna mendalam. Kami menciptakan pengalaman digital yang tidak hanya indah, tetapi juga meningkatkan konversi dan kepuasan pengguna.',
                'icon'        => 'paint-brush',
                'order'       => 5,
            ],
            [
                'title'       => 'IT Consulting & Strategy',
                'description' => 'Konsultasi strategis untuk transformasi digital organisasi Anda. Audit teknologi, roadmap IT, pemilihan vendor, dan pendampingan implementasi oleh konsultan berpengalaman kami.',
                'icon'        => 'light-bulb',
                'order'       => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['title' => $service['title']], array_merge($service, ['is_active' => true]));
        }
    }
}
