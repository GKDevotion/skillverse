<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_improvement_action_plans')) {
            return;
        }

        Schema::create('focus_zone_retention_improvement_action_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('opportunity_id')->nullable();
            $table->string('title', 180);
            $table->text('objective')->nullable();
            $table->string('owner_label', 120)->nullable();
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 24)->default('planned');
            $table->text('success_criteria')->nullable();
            $table->timestamps();

            $table->index('user_id', 'fzriap_user_idx');
            $table->index('opportunity_id', 'fzriap_opp_idx');
            $table->index('status', 'fzriap_status_idx');
            $table->index('due_date', 'fzriap_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_improvement_action_plans');
    }
};
