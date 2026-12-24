<?php

namespace Modules\CourseQuestions\Providers;

use Illuminate\Support\ServiceProvider;

class CourseQuestionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'course-questions');
    }
}
