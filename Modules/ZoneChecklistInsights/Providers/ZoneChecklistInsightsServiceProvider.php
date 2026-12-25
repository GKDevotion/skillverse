<?php
namespace Modules\ZoneChecklistInsights\Providers;
use Illuminate\Support\ServiceProvider;
class ZoneChecklistInsightsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(base_path('Modules/ZoneChecklistInsights/Resources/views'), 'zonechecklistinsights');
    }
}
