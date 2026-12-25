<?php

namespace Modules\DistractionPlanReviews\Providers;

use Illuminate\Support\ServiceProvider;

class DistractionPlanReviewsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'distractionplanreviews');
    }
}
