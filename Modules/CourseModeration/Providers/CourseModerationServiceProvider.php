<?php

namespace Modules\CourseModeration\Providers;

use Illuminate\Support\ServiceProvider;

class CourseModerationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views','course-moderation');
    }
}
