<?php

namespace Modules\FocusGoals\Providers;

use Illuminate\Support\ServiceProvider;

class FocusGoalsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusgoals');
    }
}
