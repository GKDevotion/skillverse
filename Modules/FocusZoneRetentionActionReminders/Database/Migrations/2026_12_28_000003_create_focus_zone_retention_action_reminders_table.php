<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_action_reminders')) {
            return;
        }

        Schema::create('focus_zone_retention_action_reminders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->string('reminder_channel', 20)->default('in_app');
            $table->timestamp('scheduled_for');
            $table->timestamp('sent_at')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->text('message')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fz_ret_rem_user_status_idx');
            $table->index(['status', 'scheduled_for'], 'fz_ret_rem_due_idx');
            $table->index('action_id', 'fz_ret_rem_action_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_reminders');
    }
};
