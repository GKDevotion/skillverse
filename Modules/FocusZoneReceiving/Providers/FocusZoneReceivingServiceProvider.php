<?php
namespace Modules\FocusZoneReceiving\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneReceivingServiceProvider extends ServiceProvider {
 public function boot(): void {$this->loadViewsFrom(base_path('Modules/FocusZoneReceiving/Resources/views'),'focuszonereceiving');}
}
