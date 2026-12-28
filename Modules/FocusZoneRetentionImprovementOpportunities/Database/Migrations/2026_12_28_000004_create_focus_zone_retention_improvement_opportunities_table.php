<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_improvement_opportunities')) {
            return;
        }
        Schema::create('focus_zone_retention_improvement_opportunities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->text('opportunity')->nullable();
            $table->string('priority', 20)->default('medium');
            $table->string('status', 24)->default('identified');
            $table->date('target_date')->nullable();
            $table->string('owner_label', 120)->nullable();
            $table->text('expected_benefit')->nullable();
            $table->text('outcome_notes')->nullable();
            $table->timestamps();

            $table->index('user_id', 'fzrio_user_idx');
            $table->index('priority', 'fzrio_priority_idx');
            $table->index('status', 'fzrio_status_idx');
            $table->index('target_date', 'fzrio_date_idx');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_improvement_opportunities');
    }
};
