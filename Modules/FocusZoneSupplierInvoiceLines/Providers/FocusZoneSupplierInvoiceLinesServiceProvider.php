<?php
namespace Modules\FocusZoneSupplierInvoiceLines\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierInvoiceLinesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesupplierinvoicelines'); }
}
