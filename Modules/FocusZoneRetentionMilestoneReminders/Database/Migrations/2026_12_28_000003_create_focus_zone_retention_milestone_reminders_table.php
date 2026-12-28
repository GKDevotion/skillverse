<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('focus_zone_retention_milestone_reminders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->dateTime('remind_at');
            $table->string('channel', 20)->default('in_app');
            $table->string('status', 20)->default('planned');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fz_rmr_status_idx');
            $table->index(['user_id', 'remind_at'], 'fz_rmr_time_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_reminders');
    }
};
