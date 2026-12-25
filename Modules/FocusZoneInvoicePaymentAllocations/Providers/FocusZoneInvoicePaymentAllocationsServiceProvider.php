<?php
namespace Modules\FocusZoneInvoicePaymentAllocations\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInvoicePaymentAllocationsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszoneinvoicepaymentallocations'); }
}
