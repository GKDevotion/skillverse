<?php

namespace Modules\StudyNotes\Providers;

use Illuminate\Support\ServiceProvider;

class StudyNotesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'study-notes');
    }
}
