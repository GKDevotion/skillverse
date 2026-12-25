<?php
namespace Modules\FocusZoneStocktake\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStocktakeServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneStocktake/Resources/views'),'focuszonestocktake');}
}
