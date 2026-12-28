<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_risks')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_risks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('milestone_id')->index();
            $table->string('risk_title', 180);
            $table->text('risk_details')->nullable();
            $table->string('severity', 20)->default('medium');
            $table->string('likelihood', 20)->default('medium');
            $table->string('status', 20)->default('open');
            $table->text('mitigation_plan')->nullable();
            $table->date('target_review_on')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'fz_mr_user_status_idx');
            $table->index(['milestone_id', 'status'], 'fz_mr_milestone_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_risks');
    }
};
