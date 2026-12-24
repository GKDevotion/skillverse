<?php
namespace Modules\InstructorNotes\Providers;
use Illuminate\Support\ServiceProvider;
class InstructorNotesServiceProvider extends ServiceProvider
{
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/InstructorNotes/Resources/Views'), 'instructor-notes'); }
}
