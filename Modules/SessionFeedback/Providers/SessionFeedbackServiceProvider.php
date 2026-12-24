<?php

namespace Modules\SessionFeedback\Providers;

use Illuminate\Support\ServiceProvider;

class SessionFeedbackServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'session-feedback');
    }
}
