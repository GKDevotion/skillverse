<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_review_calendar')) return;

        Schema::create('focus_zone_retention_governance_review_calendar', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_title', 180)->nullable();
            $table->string('review_type', 180)->nullable();
            $table->date('scheduled_date')->nullable();
            $table->string('review_owner', 180)->nullable();
            $table->string('status', 180)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_07_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_review_calendar');
    }
};
