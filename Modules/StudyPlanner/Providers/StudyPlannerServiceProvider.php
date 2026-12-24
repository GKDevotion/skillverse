<?php

namespace Modules\StudyPlanner\Providers;

use Illuminate\Support\ServiceProvider;

class StudyPlannerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'study-planner');
    }
}
