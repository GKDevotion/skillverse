<?php

namespace Modules\InstructorBookings\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorBookingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-bookings');
    }
}
