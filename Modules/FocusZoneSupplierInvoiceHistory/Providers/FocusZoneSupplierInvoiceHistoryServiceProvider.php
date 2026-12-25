<?php
namespace Modules\FocusZoneSupplierInvoiceHistory\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierInvoiceHistoryServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesupplierinvoicehistory'); }
}
