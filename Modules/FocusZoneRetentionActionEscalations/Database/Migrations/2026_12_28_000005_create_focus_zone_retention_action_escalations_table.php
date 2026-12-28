<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_action_escalations')) {
            return;
        }

        Schema::create('focus_zone_retention_action_escalations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->string('reason', 180);
            $table->text('details')->nullable();
            $table->string('priority', 16)->default('normal');
            $table->string('status', 20)->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fz_ret_esc_user_status_idx');
            $table->index(['user_id', 'priority'], 'fz_ret_esc_user_priority_idx');
            $table->index('action_id', 'fz_ret_esc_action_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_escalations');
    }
};
