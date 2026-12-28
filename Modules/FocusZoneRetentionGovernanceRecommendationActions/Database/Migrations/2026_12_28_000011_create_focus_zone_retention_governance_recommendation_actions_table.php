<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_recommendation_actions')) return;
        Schema::create('focus_zone_retention_governance_recommendation_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('recommendation_reference', 180)->nullable();
            $table->string('action_title', 180)->nullable();
            $table->string('action_owner', 180)->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 180)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_02_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_recommendation_actions'); }
};
