<?php

namespace Modules\InstructorMessaging\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorMessagingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-messaging');
    }
}
