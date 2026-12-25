<?php
namespace Modules\FocusPeriodComparison\Providers;
use Illuminate\Support\ServiceProvider;
class FocusPeriodComparisonServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusperiodcomparison'); }
}
