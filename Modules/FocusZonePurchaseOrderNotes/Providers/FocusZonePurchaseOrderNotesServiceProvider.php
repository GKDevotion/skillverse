<?php
namespace Modules\FocusZonePurchaseOrderNotes\Providers;use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderNotesServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderNotes/Resources/views'),'focuszonepurchaseordernotes');}}
