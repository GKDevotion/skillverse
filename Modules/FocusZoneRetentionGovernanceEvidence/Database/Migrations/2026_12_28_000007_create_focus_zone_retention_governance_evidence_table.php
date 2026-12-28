<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_evidence')) return;
        Schema::create('focus_zone_retention_governance_evidence', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_reference', 180)->nullable();
            $table->string('evidence_type', 180)->nullable();
            $table->string('title', 180)->nullable();
            $table->text('description')->nullable();
            $table->date('evidence_date')->nullable();
            $table->string('status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'focus_zone_retention_governance_ev_usr_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_evidence');
    }
};
