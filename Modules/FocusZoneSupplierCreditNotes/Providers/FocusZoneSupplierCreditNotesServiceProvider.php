<?php
namespace Modules\FocusZoneSupplierCreditNotes\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSupplierCreditNotesServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonesuppliercreditnotes'); }
}
