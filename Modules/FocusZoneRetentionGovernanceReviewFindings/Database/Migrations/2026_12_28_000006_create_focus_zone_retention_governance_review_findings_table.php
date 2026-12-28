<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_review_findings')) return;
        Schema::create('focus_zone_retention_governance_review_findings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('finding_reference',40)->nullable();
            $table->string('finding_title',180);
            $table->text('observation')->nullable();
            $table->text('expected_condition')->nullable();
            $table->string('finding_severity',16)->default('medium');
            $table->string('finding_status',20)->default('open');
            $table->text('recommended_action')->nullable();
            $table->date('target_date')->nullable();
            $table->date('closed_on')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id','fz_grf_user_idx');
            $table->index(['user_id','finding_status'],'fz_grf_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_review_findings'); }
};
