<?php
namespace Modules\FocusZoneInvoiceControl\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInvoiceControlServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszoneinvoicecontrol'); }
}
