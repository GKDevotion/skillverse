<?php
namespace Modules\FocusZoneStatementMatching\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementMatchingServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementmatching'); }
}
