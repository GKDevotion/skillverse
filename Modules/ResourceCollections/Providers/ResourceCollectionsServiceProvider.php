<?php

namespace Modules\ResourceCollections\Providers;

use Illuminate\Support\ServiceProvider;

class ResourceCollectionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'resource-collections');
    }
}
