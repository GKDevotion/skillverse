<?php

namespace Modules\FocusRoutines\Providers;

use Illuminate\Support\ServiceProvider;

class FocusRoutinesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusroutines');
    }
}
