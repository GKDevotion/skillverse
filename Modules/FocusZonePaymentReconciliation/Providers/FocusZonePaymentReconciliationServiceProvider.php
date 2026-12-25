<?php
namespace Modules\FocusZonePaymentReconciliation\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePaymentReconciliationServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonepaymentreconciliation'); }
}
