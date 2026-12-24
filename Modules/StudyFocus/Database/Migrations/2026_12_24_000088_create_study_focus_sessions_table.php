<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('study_focus_sessions')) {
            Schema::create('study_focus_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('label', 120)->nullable();
                $table->unsignedSmallInteger('planned_minutes')->default(25);
                $table->unsignedSmallInteger('completed_minutes')->default(0);
                $table->string('status', 20)->default('completed')->index();
                $table->timestamp('started_at')->index();
                $table->timestamp('ended_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'started_at'], 'sf_user_started_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_focus_sessions');
    }
};
