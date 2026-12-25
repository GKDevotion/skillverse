<?php
namespace Modules\FocusZoneSupplierStatementImports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierStatementImportsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesupplierstatementimports'); }
}
