<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Service;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\HeroSlide;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Services', Service::count())
                ->description(Service::where('is_active', true)->count() . ' active')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('primary'),

            Stat::make('Projects', Project::count())
                ->description(Project::where('is_active', true)->count() . ' active')
                ->icon('heroicon-o-folder-open')
                ->color('success'),

            Stat::make('Team Members', TeamMember::count())
                ->description(TeamMember::where('is_active', true)->count() . ' active')
                ->icon('heroicon-o-users')
                ->color('warning'),

            Stat::make('Testimonials', Testimonial::count())
                ->description(Testimonial::where('is_active', true)->count() . ' active')
                ->icon('heroicon-o-star')
                ->color('info'),

            Stat::make('Hero Slides', HeroSlide::count())
                ->description(HeroSlide::where('is_active', true)->count() . ' active')
                ->icon('heroicon-o-photo')
                ->color('danger'),
        ];
    }
}
