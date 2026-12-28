<?php
namespace Modules\FocusZoneRetentionMilestoneReviews\Providers;
use Illuminate\Support\ServiceProvider;
class ModuleServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focus-zone-retention-milestone-reviews'); }
}
