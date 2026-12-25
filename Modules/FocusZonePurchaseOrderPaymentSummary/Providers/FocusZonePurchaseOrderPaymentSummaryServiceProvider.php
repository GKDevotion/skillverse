<?php

namespace Modules\FocusZonePurchaseOrderPaymentSummary\Providers;

use Illuminate\Support\ServiceProvider;

class FocusZonePurchaseOrderPaymentSummaryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'focuszonepurchaseorderpaymentsummary');
    }
}
