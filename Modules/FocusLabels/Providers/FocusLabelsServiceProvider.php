<?php
namespace Modules\FocusLabels\Providers; use Illuminate\Support\ServiceProvider;
class FocusLabelsServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuslabels');}}