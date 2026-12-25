<?php
namespace Modules\FocusZoneStatementReconciliationInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementReconciliationInsightsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementreconciliationinsights'); }
}
