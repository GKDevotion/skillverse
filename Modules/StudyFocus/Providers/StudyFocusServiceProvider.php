<?php

namespace Modules\StudyFocus\Providers;

use Illuminate\Support\ServiceProvider;

class StudyFocusServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'studyfocus');
    }
}
