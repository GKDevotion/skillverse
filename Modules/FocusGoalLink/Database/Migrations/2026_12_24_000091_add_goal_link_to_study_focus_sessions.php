<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('study_focus_sessions') && !Schema::hasColumn('study_focus_sessions', 'focus_goal_id')) {
            Schema::table('study_focus_sessions', function (Blueprint $table) {
                $table->unsignedBigInteger('focus_goal_id')->nullable()->after('user_id');
                $table->index('focus_goal_id', 'sfs_focus_goal_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('study_focus_sessions') && Schema::hasColumn('study_focus_sessions', 'focus_goal_id')) {
            Schema::table('study_focus_sessions', function (Blueprint $table) {
                $table->dropIndex('sfs_focus_goal_idx');
                $table->dropColumn('focus_goal_id');
            });
        }
    }
};
