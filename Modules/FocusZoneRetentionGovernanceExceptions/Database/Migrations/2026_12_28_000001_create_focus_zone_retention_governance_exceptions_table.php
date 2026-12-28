<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_exceptions')) return;

        Schema::create('focus_zone_retention_governance_exceptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('fz_rge_user_idx');
            $table->string('reference_code', 40)->nullable();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('severity', 20)->default('medium');
            $table->string('status', 24)->default('open');
            $table->date('identified_on')->nullable();
            $table->date('target_resolution_date')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status'], 'fz_rge_user_status_idx');
            $table->index(['user_id', 'identified_on'], 'fz_rge_user_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_exceptions');
    }
};
