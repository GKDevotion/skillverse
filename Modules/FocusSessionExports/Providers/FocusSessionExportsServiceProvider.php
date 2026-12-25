<?php
namespace Modules\FocusSessionExports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusSessionExportsServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focussessionexports');}}