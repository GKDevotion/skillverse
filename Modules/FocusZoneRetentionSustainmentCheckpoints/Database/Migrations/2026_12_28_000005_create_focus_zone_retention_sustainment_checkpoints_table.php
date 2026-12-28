<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_sustainment_checkpoints')) {
            return;
        }

        Schema::create('focus_zone_retention_sustainment_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('checkpoint_title', 180);
            $table->date('scheduled_for')->nullable();
            $table->date('completed_on')->nullable();
            $table->string('checkpoint_type', 32)->default('progress');
            $table->string('status', 24)->default('scheduled');
            $table->text('observation')->nullable();
            $table->text('next_step')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzsc_user_idx');
            $table->index('milestone_id', 'fzsc_milestone_idx');
            $table->index('scheduled_for', 'fzsc_sched_idx');
            $table->index('status', 'fzsc_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_sustainment_checkpoints');
    }
};
