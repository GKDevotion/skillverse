<?php
namespace Modules\DistractionStrategies\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionStrategiesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractionstrategies'); }
}
