<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('distraction_action_plans')) {
            return;
        }

        Schema::create('distraction_action_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('title', 150);
            $table->text('action_description')->nullable();
            $table->string('when_to_use', 180)->nullable();
            $table->date('start_date');
            $table->date('review_date')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedInteger('completion_count')->default(0);
            $table->timestamp('last_completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'distraction_plans_user_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distraction_action_plans');
    }
};
