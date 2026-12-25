<?php
namespace Modules\FocusZoneSupplierStatementReconciliation\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierStatementReconciliationServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesupplierstatementreconciliation'); }
}
