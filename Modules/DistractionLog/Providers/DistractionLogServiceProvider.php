<?php
namespace Modules\DistractionLog\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionLogServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractionlog'); }
}
