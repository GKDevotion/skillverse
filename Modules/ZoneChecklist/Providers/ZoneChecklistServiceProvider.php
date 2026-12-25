<?php
namespace Modules\ZoneChecklist\Providers;
use Illuminate\Support\ServiceProvider;
class ZoneChecklistServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(base_path('Modules/ZoneChecklist/Resources/views'), 'zonechecklist');
    }
}
