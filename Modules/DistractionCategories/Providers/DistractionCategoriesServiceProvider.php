<?php
namespace Modules\DistractionCategories\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionCategoriesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractioncategories'); }
}
