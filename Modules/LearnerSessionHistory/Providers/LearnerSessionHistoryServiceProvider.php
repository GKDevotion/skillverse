<?php
namespace Modules\LearnerSessionHistory\Providers;
use Illuminate\Support\ServiceProvider;
class LearnerSessionHistoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(base_path('Modules/LearnerSessionHistory/Resources/Views'), 'learner-session-history');
    }
}
