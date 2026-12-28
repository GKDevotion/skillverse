<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_evidence_reviews')) return;
        Schema::create('focus_zone_retention_governance_evidence_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('evidence_reference', 180)->nullable();
            $table->string('reviewer_name', 180)->nullable();
            $table->string('review_outcome', 180)->nullable();
            $table->date('review_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_01_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_evidence_reviews'); }
};
