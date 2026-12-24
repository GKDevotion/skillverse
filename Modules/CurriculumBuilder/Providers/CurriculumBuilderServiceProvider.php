<?php

namespace Modules\CurriculumBuilder\Providers;

use Illuminate\Support\ServiceProvider;

class CurriculumBuilderServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views','curriculum-builder');
    }
}
