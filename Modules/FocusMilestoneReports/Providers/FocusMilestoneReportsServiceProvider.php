<?php
namespace Modules\FocusMilestoneReports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusMilestoneReportsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusmilestonereports'); }
}
