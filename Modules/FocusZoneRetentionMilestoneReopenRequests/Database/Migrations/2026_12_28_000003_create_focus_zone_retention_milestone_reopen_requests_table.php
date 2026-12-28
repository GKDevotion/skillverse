<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_reopen_requests')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_reopen_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('title', 180);
            $table->text('reopen_reason');
            $table->text('required_follow_up')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('requested');
            $table->text('decision_note')->nullable();
            $table->timestamp('decision_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fzcmrr_user_idx');
            $table->index('milestone_id', 'fzcmrr_mile_idx');
            $table->index('status', 'fzcmrr_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_reopen_requests');
    }
};
