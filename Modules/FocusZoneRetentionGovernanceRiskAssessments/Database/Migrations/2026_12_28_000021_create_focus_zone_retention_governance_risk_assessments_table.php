<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_risk_assessments')) return;

        Schema::create('focus_zone_retention_governance_risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('risk_reference', 180)->nullable();
            $table->string('risk_title', 180)->nullable();
            $table->string('likelihood', 180)->nullable();
            $table->string('impact', 180)->nullable();
            $table->text('mitigation')->nullable();
            $table->date('review_date')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_02_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_risk_assessments');
    }
};
