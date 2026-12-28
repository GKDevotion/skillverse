<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_review_schedules')) return;
        Schema::create('focus_zone_retention_governance_review_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_reference', 40)->nullable();
            $table->string('review_title', 180);
            $table->string('review_scope', 24)->default('general');
            $table->text('objectives')->nullable();
            $table->date('planned_start')->nullable();
            $table->date('planned_end')->nullable();
            $table->string('review_status', 20)->default('planned');
            $table->text('review_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fz_grs_user_idx');
            $table->index(['user_id','review_status'], 'fz_grs_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_review_schedules'); }
};
