<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_improvement_plan_reviews')) {
            return;
        }

        Schema::create('focus_zone_retention_improvement_plan_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_plan_id');
            $table->date('reviewed_on');
            $table->unsignedTinyInteger('effectiveness_score')->nullable();
            $table->string('decision', 24)->default('continue');
            $table->text('findings')->nullable();
            $table->text('recommendations')->nullable();
            $table->timestamps();

            $table->index('user_id', 'fzripr_user_idx');
            $table->index('action_plan_id', 'fzripr_plan_idx');
            $table->index('reviewed_on', 'fzripr_date_idx');
            $table->index('decision', 'fzripr_decision_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_improvement_plan_reviews');
    }
};
