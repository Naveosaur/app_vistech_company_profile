<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'headline'     => 'We Build Digital Excellence',
                'subheadline'  => 'Specialists in',
                'typed_words'  => ['IT Solutions', 'Cloud Systems', 'AI & ML', 'Mobile Apps', 'Smart Technology'],
                'cta_text'     => 'Explore Our Work',
                'cta_url'      => '#portfolio',
                'order'        => 1,
            ],
            [
                'headline'     => 'Transforming Ideas Into Reality',
                'subheadline'  => 'Experts in',
                'typed_words'  => ['Custom Software', 'Network Systems', 'Security Solutions', 'DevOps & Cloud'],
                'cta_text'     => 'Our Services',
                'cta_url'      => '#services',
                'order'        => 2,
            ],
            [
                'headline'     => 'Your Technology Partner',
                'subheadline'  => 'Delivering',
                'typed_words'  => ['Innovation', 'Performance', 'Reliability', 'Growth'],
                'cta_text'     => 'Get In Touch',
                'cta_url'      => '#contact',
                'order'        => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(['headline' => $slide['headline']], array_merge($slide, ['is_active' => true]));
        }
    }
}
