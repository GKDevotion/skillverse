<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_decisions')) return;
        Schema::create('focus_zone_retention_governance_decisions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('fz_rgd_user_idx');
            $table->string('decision_reference', 40)->nullable();
            $table->string('subject', 180);
            $table->text('context')->nullable();
            $table->text('decision')->nullable();
            $table->text('rationale')->nullable();
            $table->string('decision_status', 20)->default('draft');
            $table->date('decided_on')->nullable();
            $table->date('review_on')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'decision_status'], 'fz_rgd_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_decisions'); }
};
