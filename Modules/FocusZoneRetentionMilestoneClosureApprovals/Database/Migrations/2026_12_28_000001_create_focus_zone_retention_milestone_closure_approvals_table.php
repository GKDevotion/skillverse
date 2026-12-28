<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_closure_approvals')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_closure_approvals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('request_title', 180);
            $table->text('closure_summary')->nullable();
            $table->string('requested_reviewer', 180)->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('review_note')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fzcmca_user_idx');
            $table->index('milestone_id', 'fzcmca_mile_idx');
            $table->index('status', 'fzcmca_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_closure_approvals');
    }
};
