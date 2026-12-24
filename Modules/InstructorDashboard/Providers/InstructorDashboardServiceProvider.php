<?php

namespace Modules\InstructorDashboard\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorDashboardServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-dashboard');
    }
}
