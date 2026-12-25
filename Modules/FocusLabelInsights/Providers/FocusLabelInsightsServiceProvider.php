<?php
namespace Modules\FocusLabelInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusLabelInsightsServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuslabelinsights');}}