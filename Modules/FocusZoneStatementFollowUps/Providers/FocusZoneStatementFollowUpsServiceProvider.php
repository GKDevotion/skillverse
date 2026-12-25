<?php
namespace Modules\FocusZoneStatementFollowUps\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementFollowUpsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementfollowups'); }
}
