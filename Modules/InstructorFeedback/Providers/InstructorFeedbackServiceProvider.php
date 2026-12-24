<?php

namespace Modules\InstructorFeedback\Providers;

use Illuminate\Support\ServiceProvider;

class InstructorFeedbackServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'instructor-feedback');
    }
}
