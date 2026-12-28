<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_stakeholders')) return;
        Schema::create('focus_zone_retention_governance_stakeholders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('stakeholder_name', 180)->nullable();
            $table->string('role_title', 180)->nullable();
            $table->string('department', 180)->nullable();
            $table->string('contact_email', 180)->nullable();
            $table->text('involvement')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_04_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_stakeholders'); }
};
