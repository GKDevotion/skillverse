<?php

namespace Modules\InstructorDirectory\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorDirectoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-directory');
    }
}
