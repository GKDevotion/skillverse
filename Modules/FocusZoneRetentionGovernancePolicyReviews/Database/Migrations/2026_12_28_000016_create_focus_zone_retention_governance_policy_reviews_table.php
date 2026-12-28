<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_policy_reviews')) return;
        Schema::create('focus_zone_retention_governance_policy_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('policy_name', 180)->nullable();
            $table->string('version_reference', 180)->nullable();
            $table->date('review_date')->nullable();
            $table->date('next_review_date')->nullable();
            $table->string('review_status', 180)->nullable();
            $table->text('comments')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_07_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_policy_reviews'); }
};
