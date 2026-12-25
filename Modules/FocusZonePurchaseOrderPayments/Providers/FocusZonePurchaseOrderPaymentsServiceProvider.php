<?php

namespace Modules\FocusZonePurchaseOrderPayments\Providers;

use Illuminate\Support\ServiceProvider;

class FocusZonePurchaseOrderPaymentsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'focuszonepurchaseorderpayments');
    }
}
