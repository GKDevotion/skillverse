<?php
namespace Modules\FocusTemplates\Providers; use Illuminate\Support\ServiceProvider;
class FocusTemplatesServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focustemplates');}}