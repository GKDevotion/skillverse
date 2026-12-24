<?php

namespace Modules\CoursePrerequisites\Providers;

use Illuminate\Support\ServiceProvider;

class CoursePrerequisitesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views','course-prerequisites');
    }
}
