<?php

namespace Modules\FocusWeeklyReview\Providers;

use Illuminate\Support\ServiceProvider;

class FocusWeeklyReviewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusweeklyreview');
    }
}
