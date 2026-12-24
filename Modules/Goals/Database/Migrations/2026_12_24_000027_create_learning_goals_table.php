<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('learning_goals')) {
            Schema::create('learning_goals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('title', 191);
                $table->string('goal_type', 30)->default('weekly_minutes');
                $table->unsignedInteger('target_value')->default(60);
                $table->unsignedInteger('current_value')->default(0);
                $table->date('period_start');
                $table->date('period_end');
                $table->string('status', 20)->default('active')->index();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->index(['user_id','status'], 'learning_goal_user_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_goals');
    }
};
