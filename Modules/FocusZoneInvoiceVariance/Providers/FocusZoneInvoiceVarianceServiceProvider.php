<?php
namespace Modules\FocusZoneInvoiceVariance\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInvoiceVarianceServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszoneinvoicevariance'); }
}
