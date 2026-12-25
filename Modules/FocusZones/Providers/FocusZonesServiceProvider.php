<?php
namespace Modules\FocusZones\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/FocusZones/Resources/views'), 'focuszones'); }
}
