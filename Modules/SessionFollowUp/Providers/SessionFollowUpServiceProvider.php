<?php
namespace Modules\SessionFollowUp\Providers;
use Illuminate\Support\ServiceProvider;
class SessionFollowUpServiceProvider extends ServiceProvider
{
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/SessionFollowUp/Resources/Views'), 'session-follow-up'); }
}
