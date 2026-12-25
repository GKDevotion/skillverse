<?php
namespace Modules\FocusZoneSessions\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSessionsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/FocusZoneSessions/Resources/views'), 'focuszonesessions'); }
}
