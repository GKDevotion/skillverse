<?php

namespace Modules\InstructorAvailability\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorAvailabilityServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-availability');
    }
}
