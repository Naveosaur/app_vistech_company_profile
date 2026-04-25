<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\SiteSetting;
use App\Models\HeroSlide;
use App\Models\Service;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings     = SiteSetting::all()->pluck('value', 'key');
        $heroSlides   = HeroSlide::active()->ordered()->get();
        $services     = Service::active()->ordered()->get();
        $projects     = Project::active()->ordered()->get();
        $team         = TeamMember::active()->ordered()->get();
        $testimonials = Testimonial::active()->get();

        $categories = $projects->pluck('category')->unique()->values();

        return view('welcome', compact(
            'settings', 'heroSlides', 'services',
            'projects', 'team', 'testimonials', 'categories'
        ));
    }
}
