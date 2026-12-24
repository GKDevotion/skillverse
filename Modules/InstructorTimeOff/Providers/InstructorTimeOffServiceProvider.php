<?php
namespace Modules\InstructorTimeOff\Providers;
use Illuminate\Support\ServiceProvider;
class InstructorTimeOffServiceProvider extends ServiceProvider
{
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/InstructorTimeOff/Resources/Views'), 'instructor-time-off'); }
}
