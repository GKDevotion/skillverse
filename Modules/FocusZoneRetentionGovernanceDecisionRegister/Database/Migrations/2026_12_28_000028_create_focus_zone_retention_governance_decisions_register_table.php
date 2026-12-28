<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_decisions_register')) return;

        Schema::create('focus_zone_retention_governance_decisions_register', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('decision_reference', 180)->nullable();
            $table->string('decision_title', 180)->nullable();
            $table->date('decision_date')->nullable();
            $table->string('decision_owner', 180)->nullable();
            $table->text('decision_detail')->nullable();
            $table->string('implementation_status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_09_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_decisions_register');
    }
};
