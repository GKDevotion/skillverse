<?php
namespace Modules\FocusZoneStatementMatchHistory\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementMatchHistoryServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementmatchhistory'); }
}
