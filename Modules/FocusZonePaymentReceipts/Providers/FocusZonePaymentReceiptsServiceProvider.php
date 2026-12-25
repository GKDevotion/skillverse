<?php
namespace Modules\FocusZonePaymentReceipts\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePaymentReceiptsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonepaymentreceipts'); }
}
