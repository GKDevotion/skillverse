<?php
namespace Modules\Admin\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class AdminDashboardService
{
    public function summary(): array
    {
        $summary = ['users' => 0, 'published_content' => null, 'courses' => null, 'events' => null];
        if (Schema::hasTable('users')) $summary['users'] = DB::table('users')->count();
        if (Schema::hasTable('articles')) $summary['published_content'] = DB::table('articles')->where('status', 'published')->count();
        if (Schema::hasTable('courses')) $summary['courses'] = DB::table('courses')->count();
        if (Schema::hasTable('learning_events')) $summary['events'] = DB::table('learning_events')->where('status', 'published')->count();
        return $summary;
    }
}
