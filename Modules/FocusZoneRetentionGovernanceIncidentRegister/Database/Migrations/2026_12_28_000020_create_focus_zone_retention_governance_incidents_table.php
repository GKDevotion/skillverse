<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_incidents')) return;

        Schema::create('focus_zone_retention_governance_incidents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('incident_reference', 180)->nullable();
            $table->string('incident_title', 180)->nullable();
            $table->date('incident_date')->nullable();
            $table->string('severity', 180)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv97_01_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_incidents');
    }
};
