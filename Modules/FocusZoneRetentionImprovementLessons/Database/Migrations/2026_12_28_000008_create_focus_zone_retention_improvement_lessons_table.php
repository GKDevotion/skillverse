<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_improvement_lessons')) {
            return;
        }

        Schema::create('focus_zone_retention_improvement_lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_plan_id')->nullable();
            $table->string('lesson_title', 180);
            $table->string('lesson_type', 32)->default('learning');
            $table->text('context')->nullable();
            $table->text('lesson_learned');
            $table->text('recommended_practice')->nullable();
            $table->string('visibility', 20)->default('private');
            $table->timestamps();

            $table->index('user_id', 'fzril_user_idx');
            $table->index('action_plan_id', 'fzril_plan_idx');
            $table->index('lesson_type', 'fzril_type_idx');
            $table->index('visibility', 'fzril_visibility_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_improvement_lessons');
    }
};
