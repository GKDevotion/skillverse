<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_audit_findings')) return;

        Schema::create('focus_zone_retention_governance_audit_findings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('audit_reference', 180)->nullable();
            $table->string('finding_title', 180)->nullable();
            $table->text('finding_detail')->nullable();
            $table->string('severity', 180)->nullable();
            $table->text('recommendation')->nullable();
            $table->date('target_date')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_04_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_audit_findings');
    }
};
