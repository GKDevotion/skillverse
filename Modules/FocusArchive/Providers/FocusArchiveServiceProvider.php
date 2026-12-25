<?php
namespace Modules\FocusArchive\Providers;
use Illuminate\Support\ServiceProvider;
class FocusArchiveServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusarchive'); }
}
