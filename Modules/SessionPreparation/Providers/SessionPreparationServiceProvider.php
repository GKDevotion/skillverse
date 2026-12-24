<?php
namespace Modules\SessionPreparation\Providers;
use Illuminate\Support\ServiceProvider;
class SessionPreparationServiceProvider extends ServiceProvider
{
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/SessionPreparation/Resources/Views'), 'session-preparation'); }
}
