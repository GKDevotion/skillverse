<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_post_closure_reviews')) {
            return;
        }

        Schema::create('focus_zone_retention_post_closure_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('milestone_id')->nullable();
            $table->string('review_title', 180);
            $table->date('review_date')->nullable();
            $table->string('review_type', 32)->default('effectiveness');
            $table->unsignedTinyInteger('effectiveness_score')->nullable();
            $table->string('review_status', 24)->default('planned');
            $table->text('findings')->nullable();
            $table->text('recommended_action')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzpcr_user_idx');
            $table->index('milestone_id', 'fzpcr_milestone_idx');
            $table->index('review_date', 'fzpcr_date_idx');
            $table->index('review_status', 'fzpcr_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_post_closure_reviews');
    }
};
