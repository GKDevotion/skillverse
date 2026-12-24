<?php
namespace Modules\InstructorCalendar\Providers;
use Illuminate\Support\ServiceProvider;
class InstructorCalendarServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(base_path('Modules/InstructorCalendar/Resources/Views'), 'instructor-calendar');
    }
}
