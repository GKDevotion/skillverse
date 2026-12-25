<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_dispute_retention_reviews')) return;

        Schema::create('focus_zone_dispute_retention_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('archive_id');
            $table->string('decision', 24);
            $table->string('review_reason', 32);
            $table->text('review_note')->nullable();
            $table->date('reviewed_on');
            $table->timestamps();
            $table->index(['user_id', 'archive_id'], 'fz_ret_review_owner_idx');
            $table->index(['user_id', 'decision'], 'fz_ret_review_decision_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_dispute_retention_reviews');
    }
};
