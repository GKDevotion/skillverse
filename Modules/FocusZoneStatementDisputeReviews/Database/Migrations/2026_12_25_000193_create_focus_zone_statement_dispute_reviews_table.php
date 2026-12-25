<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_statement_dispute_reviews')) {
            return;
        }

        Schema::create('focus_zone_statement_dispute_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dispute_id');
            $table->unsignedTinyInteger('review_score');
            $table->string('quality_rating', 24);
            $table->text('review_note')->nullable();
            $table->date('reviewed_on');
            $table->timestamps();
            $table->unique(['user_id', 'dispute_id'], 'fz_dispute_review_user_case_uq');
            $table->index(['user_id', 'reviewed_on'], 'fz_dispute_review_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_statement_dispute_reviews');
    }
};
