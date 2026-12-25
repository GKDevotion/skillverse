<?php

namespace Modules\FocusZonePurchaseOrderStatusHistory\Providers;

use Illuminate\Support\ServiceProvider;

class FocusZonePurchaseOrderStatusHistoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'focuszonepurchaseorderstatushistory');
    }
}
