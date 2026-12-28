<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_controls')) return;
        Schema::create('focus_zone_retention_governance_controls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('control_reference', 40)->nullable();
            $table->string('control_name', 180);
            $table->text('control_description')->nullable();
            $table->string('control_type', 24)->default('preventive');
            $table->string('implementation_status', 24)->default('planned');
            $table->string('effectiveness', 20)->default('not_assessed');
            $table->date('last_tested_on')->nullable();
            $table->date('next_test_due')->nullable();
            $table->text('evidence_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fz_ctrl_user_idx');
            $table->index(['user_id', 'implementation_status'], 'fz_ctrl_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_controls'); }
};
