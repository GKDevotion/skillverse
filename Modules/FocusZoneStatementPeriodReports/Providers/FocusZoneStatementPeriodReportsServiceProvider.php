<?php
namespace Modules\FocusZoneStatementPeriodReports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementPeriodReportsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementperiodreports'); }
}
