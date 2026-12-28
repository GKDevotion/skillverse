<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_milestones')) return;
        Schema::create('focus_zone_retention_governance_milestones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('milestone_name', 180)->nullable();
            $table->text('description')->nullable();
            $table->date('target_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->string('status', 180)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_03_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_milestones'); }
};
