<?php
namespace Modules\FocusZoneCreditNoteApplications\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneCreditNoteApplicationsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonecreditnoteapplications'); }
}
