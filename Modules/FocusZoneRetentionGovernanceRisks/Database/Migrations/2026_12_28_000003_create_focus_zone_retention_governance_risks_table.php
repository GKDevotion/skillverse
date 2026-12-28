<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_risks')) return;

        Schema::create('focus_zone_retention_governance_risks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('risk_reference', 40)->nullable();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('likelihood', 16)->default('possible');
            $table->string('impact', 16)->default('moderate');
            $table->string('risk_level', 16)->default('medium');
            $table->string('status', 20)->default('identified');
            $table->text('mitigation_plan')->nullable();
            $table->date('review_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fz_risk_user_idx');
            $table->index(['user_id', 'status'], 'fz_risk_user_status_idx');
            $table->index(['user_id', 'risk_level'], 'fz_risk_user_level_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_risks');
    }
};
