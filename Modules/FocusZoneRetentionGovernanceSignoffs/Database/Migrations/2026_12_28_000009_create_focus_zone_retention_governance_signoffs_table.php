<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_signoffs')) return;
        Schema::create('focus_zone_retention_governance_signoffs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('review_reference', 180)->nullable();
            $table->string('review_period', 180)->nullable();
            $table->string('decision', 180)->nullable();
            $table->string('signed_by', 180)->nullable();
            $table->date('signed_at')->nullable();
            $table->text('comments')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'focus_zone_retention_governance_si_usr_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_signoffs');
    }
};
