<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_closure_lessons')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_closure_lessons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('lesson_type', 50)->default('improvement');
            $table->string('title', 180);
            $table->text('lesson_detail');
            $table->text('recommended_action')->nullable();
            $table->string('impact_level', 20)->default('medium');
            $table->boolean('share_with_team')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fzcmcl_user_idx');
            $table->index('milestone_id', 'fzcmcl_mile_idx');
            $table->index('lesson_type', 'fzcmcl_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_closure_lessons');
    }
};
