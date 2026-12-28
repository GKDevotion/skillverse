<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_sustainment_reviews')) {
            return;
        }
        Schema::create('focus_zone_retention_sustainment_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_title', 180);
            $table->date('reviewed_on');
            $table->unsignedTinyInteger('health_score')->nullable();
            $table->string('decision', 32)->default('continue');
            $table->text('observations')->nullable();
            $table->text('next_steps')->nullable();
            $table->timestamps();
            $table->index('user_id', 'fzs_rev_user_idx');
            $table->index('reviewed_on', 'fzs_rev_date_idx');
            $table->index('decision', 'fzs_rev_decision_idx');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_sustainment_reviews');
    }
};
