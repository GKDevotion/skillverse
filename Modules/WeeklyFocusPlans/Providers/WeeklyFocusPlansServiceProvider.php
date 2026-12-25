<?php
namespace Modules\WeeklyFocusPlans\Providers;
use Illuminate\Support\ServiceProvider;
class WeeklyFocusPlansServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','weeklyfocusplans');}}