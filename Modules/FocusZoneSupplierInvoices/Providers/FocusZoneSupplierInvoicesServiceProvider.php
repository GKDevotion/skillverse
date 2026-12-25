<?php
namespace Modules\FocusZoneSupplierInvoices\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierInvoicesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesupplierinvoices'); }
}
