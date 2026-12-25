<?php
namespace Modules\FocusZoneQuoteDecisions\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneQuoteDecisionsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneQuoteDecisions/Resources/views'),'focuszonequotedecisions');}
}
