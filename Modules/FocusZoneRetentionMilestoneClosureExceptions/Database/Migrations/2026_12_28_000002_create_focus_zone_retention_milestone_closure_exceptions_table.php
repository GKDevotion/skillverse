<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_closure_exceptions')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_closure_exceptions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('exception_type', 80);
            $table->string('title', 180);
            $table->text('reason');
            $table->text('mitigation_plan')->nullable();
            $table->string('status', 30)->default('open');
            $table->date('review_due_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fzcmce_user_idx');
            $table->index('milestone_id', 'fzcmce_mile_idx');
            $table->index('status', 'fzcmce_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_closure_exceptions');
    }
};
