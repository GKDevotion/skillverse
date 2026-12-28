<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_review_actions')) {
            return;
        }

        Schema::create('focus_zone_retention_review_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('archive_id');
            $table->unsignedBigInteger('review_completion_id')->nullable();
            $table->string('action_title', 180);
            $table->text('details')->nullable();
            $table->date('due_on')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fz_ret_action_user_status_idx');
            $table->index(['user_id', 'due_on'], 'fz_ret_action_user_due_idx');
            $table->index('archive_id', 'fz_ret_action_archive_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_review_actions');
    }
};
