<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('focus_zone_retention_action_milestones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->string('milestone_title', 180);
            $table->text('details')->nullable();
            $table->date('due_on')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'action_id'], 'fz_ram_action_idx');
            $table->index(['user_id', 'status'], 'fz_ram_status_idx');
            $table->index(['user_id', 'due_on'], 'fz_ram_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_milestones');
    }
};
