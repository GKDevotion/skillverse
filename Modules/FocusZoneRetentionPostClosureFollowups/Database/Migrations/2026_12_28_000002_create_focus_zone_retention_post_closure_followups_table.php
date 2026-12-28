<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_post_closure_followups')) {
            return;
        }

        Schema::create('focus_zone_retention_post_closure_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('title', 180);
            $table->text('purpose')->nullable();
            $table->date('due_date')->nullable();
            $table->date('completed_at')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->string('status', 24)->default('open');
            $table->text('outcome_note')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzpcf_user_idx');
            $table->index('milestone_id', 'fzpcf_milestone_idx');
            $table->index('due_date', 'fzpcf_due_idx');
            $table->index('status', 'fzpcf_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_post_closure_followups');
    }
};
