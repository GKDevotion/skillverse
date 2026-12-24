<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('study_plan_sessions')) {
            Schema::create('study_plan_sessions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('course_id')->nullable()->index();
                $table->string('title', 160);
                $table->text('description')->nullable();
                $table->dateTime('starts_at');
                $table->unsignedSmallInteger('duration_minutes')->default(30);
                $table->string('status', 20)->default('planned')->index();
                $table->dateTime('completed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['user_id', 'starts_at'], 'study_plan_user_start_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plan_sessions');
    }
};
