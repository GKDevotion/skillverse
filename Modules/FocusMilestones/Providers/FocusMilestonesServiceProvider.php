<?php
namespace Modules\FocusMilestones\Providers;
use Illuminate\Support\ServiceProvider;
class FocusMilestonesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusmilestones'); }
}
