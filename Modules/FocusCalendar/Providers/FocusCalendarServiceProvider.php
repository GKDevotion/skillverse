<?php
namespace Modules\FocusCalendar\Providers;
use Illuminate\Support\ServiceProvider;
class FocusCalendarServiceProvider extends ServiceProvider {
    public function boot(): void {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focuscalendar');
    }
}
