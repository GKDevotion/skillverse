<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_remediation_plans')) return;

        Schema::create('focus_zone_retention_governance_remediation_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('finding_reference', 180)->nullable();
            $table->string('plan_title', 180)->nullable();
            $table->string('action_owner', 180)->nullable();
            $table->date('target_date')->nullable();
            $table->string('progress_status', 180)->nullable();
            $table->text('plan_details')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_05_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_remediation_plans');
    }
};
