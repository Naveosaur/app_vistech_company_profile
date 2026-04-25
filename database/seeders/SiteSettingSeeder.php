<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',    'value' => 'Visio Techno',                              'type' => 'text'],
            ['key' => 'tagline',      'value' => 'Innovating Your Digital Future',            'type' => 'text'],
            ['key' => 'logo_text',    'value' => 'Visio<span class="text-brand-cyan">Techno</span>', 'type' => 'text'],
            ['key' => 'about_text',   'value' => '<p>Visio Techno adalah perusahaan teknologi informasi terdepan yang berdedikasi untuk mentransformasi bisnis Anda melalui solusi digital inovatif. Sejak 2016, kami telah melayani ratusan klien dari berbagai industri dengan pendekatan yang berorientasi pada hasil dan kualitas.</p><p class="mt-4">Kami percaya bahwa teknologi yang tepat dapat membuka peluang tak terbatas. Tim kami yang berpengalaman siap mendampingi perjalanan digital Anda dari konsep hingga implementasi penuh.</p>', 'type' => 'richtext'],

            // Stats
            ['key' => 'stat_years',    'value' => '8',   'type' => 'text'],
            ['key' => 'stat_projects', 'value' => '350', 'type' => 'text'],
            ['key' => 'stat_clients',  'value' => '180', 'type' => 'text'],
            ['key' => 'stat_team',     'value' => '45',  'type' => 'text'],

            // Contact
            ['key' => 'contact_email',   'value' => 'hello@visiotechno.id',               'type' => 'text'],
            ['key' => 'contact_phone',   'value' => '+62 21 5555 8888',                   'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Gedung Sudirman Plaza Lt. 12\nJl. Jend. Sudirman Kav. 10\nJakarta Selatan 12930', 'type' => 'textarea'],
            ['key' => 'contact_hours',   'value' => 'Senin – Jumat: 09.00 – 18.00 WIB',  'type' => 'text'],

            // Social
            ['key' => 'linkedin_url',  'value' => 'https://linkedin.com/company/visiotechno', 'type' => 'text'],
            ['key' => 'github_url',    'value' => 'https://github.com/visiotechno',           'type' => 'text'],
            ['key' => 'twitter_url',   'value' => 'https://twitter.com/visiotechno',          'type' => 'text'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/visiotechno',        'type' => 'text'],

            // SEO
            ['key' => 'meta_description', 'value' => 'Visio Techno — Solusi IT terpercaya untuk bisnis Anda. Custom software, cloud infrastructure, AI & machine learning, mobile apps, dan konsultasi teknologi.', 'type' => 'textarea'],
            ['key' => 'og_image',         'value' => '',  'type' => 'image'],

            // Colors
            ['key' => 'primary_color',   'value' => '#2E2D8F', 'type' => 'color'],
            ['key' => 'secondary_color', 'value' => '#00AEEF', 'type' => 'color'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], [
                'value' => $setting['value'],
                'type'  => $setting['type'],
            ]);
        }
    }
}
