<?php

namespace Modules\FocusReflections\Providers;

use Illuminate\Support\ServiceProvider;

class FocusReflectionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusreflections');
    }
}
