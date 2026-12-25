<?php
namespace Modules\FocusZoneAdjustedInvoiceBalances\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneAdjustedInvoiceBalancesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszoneadjustedinvoicebalances'); }
}
