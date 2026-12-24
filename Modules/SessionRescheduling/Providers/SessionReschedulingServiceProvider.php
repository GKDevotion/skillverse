<?php
namespace Modules\SessionRescheduling\Providers;
use Illuminate\Support\ServiceProvider;
class SessionReschedulingServiceProvider extends ServiceProvider
{
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/SessionRescheduling/Resources/Views'), 'session-rescheduling'); }
}
