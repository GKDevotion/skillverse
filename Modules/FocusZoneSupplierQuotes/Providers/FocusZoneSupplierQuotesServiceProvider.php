<?php
namespace Modules\FocusZoneSupplierQuotes\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierQuotesServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneSupplierQuotes/Resources/views'),'focuszonesupplierquotes');}
}
