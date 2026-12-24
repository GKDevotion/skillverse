<?php
namespace Modules\CurriculumExport\Providers;
use Illuminate\Support\ServiceProvider;
class CurriculumExportServiceProvider extends ServiceProvider { public function boot(): void { $this->loadRoutesFrom(__DIR__.'/../Routes/admin.php'); $this->loadViewsFrom(__DIR__.'/../Resources/views','curriculum-export'); } }
