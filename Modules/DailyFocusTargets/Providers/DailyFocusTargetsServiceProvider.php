<?php
namespace Modules\DailyFocusTargets\Providers; use Illuminate\Support\ServiceProvider;
class DailyFocusTargetsServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','dailyfocustargets');}}