<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_sustainment_actions')) {
            return;
        }

        Schema::create('focus_zone_retention_sustainment_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('action_title', 180);
            $table->string('owner_label', 120)->nullable();
            $table->date('target_date')->nullable();
            $table->string('frequency', 24)->default('one_time');
            $table->string('status', 24)->default('planned');
            $table->text('success_measure')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzsa_user_idx');
            $table->index('milestone_id', 'fzsa_milestone_idx');
            $table->index('target_date', 'fzsa_target_idx');
            $table->index('status', 'fzsa_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_sustainment_actions');
    }
};
