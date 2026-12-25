<?php
namespace Modules\DistractionRecovery\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionRecoveryServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractionrecovery'); }
}
