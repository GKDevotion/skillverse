<?php
namespace Modules\FocusZoneRetentionDependencyReadiness\Providers;
use Illuminate\Support\ServiceProvider;
class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'focus-zone-retention-dependency-readiness');
    }
}
