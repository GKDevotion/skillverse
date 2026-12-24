<?php
namespace Modules\SessionReminders\Providers;
use Illuminate\Support\ServiceProvider;
use Modules\SessionReminders\Console\Commands\DispatchSessionReminders;
class SessionRemindersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) $this->commands([DispatchSessionReminders::class]);
    }
}
