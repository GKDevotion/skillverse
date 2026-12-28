<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_sustainment_issues')) {
            return;
        }

        Schema::create('focus_zone_retention_sustainment_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('issue_title', 180);
            $table->string('severity', 20)->default('medium');
            $table->string('issue_status', 24)->default('open');
            $table->date('identified_on')->nullable();
            $table->date('target_resolution_date')->nullable();
            $table->text('impact_description')->nullable();
            $table->text('mitigation_plan')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzsi_user_idx');
            $table->index('milestone_id', 'fzsi_milestone_idx');
            $table->index('severity', 'fzsi_severity_idx');
            $table->index('issue_status', 'fzsi_status_idx');
            $table->index('target_resolution_date', 'fzsi_target_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_sustainment_issues');
    }
};
