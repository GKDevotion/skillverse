<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_assurance_reports')) return;

        Schema::create('focus_zone_retention_governance_assurance_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('report_title', 180)->nullable();
            $table->string('reporting_period', 180)->nullable();
            $table->string('prepared_by', 180)->nullable();
            $table->date('issue_date')->nullable();
            $table->string('assurance_rating', 180)->nullable();
            $table->text('summary')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_10_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_assurance_reports');
    }
};
