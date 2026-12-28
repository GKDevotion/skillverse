<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_issue_escalations')) return;

        Schema::create('focus_zone_retention_governance_issue_escalations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('issue_reference', 180)->nullable();
            $table->text('issue_summary')->nullable();
            $table->string('escalation_level', 180)->nullable();
            $table->string('escalated_to', 180)->nullable();
            $table->date('escalation_date')->nullable();
            $table->string('resolution_status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_08_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_issue_escalations');
    }
};
