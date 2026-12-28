<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_recommendations')) return;
        Schema::create('focus_zone_retention_governance_recommendations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_reference', 180)->nullable();
            $table->text('recommendation')->nullable();
            $table->string('priority', 180)->nullable();
            $table->string('owner_name', 180)->nullable();
            $table->date('target_date')->nullable();
            $table->string('status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'focus_zone_retention_governance_re_usr_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_recommendations');
    }
};
