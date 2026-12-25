<?php
namespace Modules\FocusZoneDisputeSlaReminders\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneDisputeSlaRemindersServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonedisputeslareminders');}
}
