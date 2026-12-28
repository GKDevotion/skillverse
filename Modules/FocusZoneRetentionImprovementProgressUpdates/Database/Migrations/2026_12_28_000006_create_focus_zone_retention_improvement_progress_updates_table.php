<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_improvement_progress_updates')) {
            return;
        }

        Schema::create('focus_zone_retention_improvement_progress_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_plan_id');
            $table->date('update_date');
            $table->unsignedTinyInteger('progress_percent')->nullable();
            $table->string('status', 24)->default('in_progress');
            $table->text('update_summary');
            $table->text('blockers')->nullable();
            $table->text('next_step')->nullable();
            $table->timestamps();

            $table->index('user_id', 'fzrip_user_idx');
            $table->index('action_plan_id', 'fzrip_plan_idx');
            $table->index('update_date', 'fzrip_date_idx');
            $table->index('status', 'fzrip_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_improvement_progress_updates');
    }
};
