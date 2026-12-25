<?php
namespace Modules\FocusZoneCreditNoteAttachments\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneCreditNoteAttachmentsServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonecreditnoteattachments'); }
}
