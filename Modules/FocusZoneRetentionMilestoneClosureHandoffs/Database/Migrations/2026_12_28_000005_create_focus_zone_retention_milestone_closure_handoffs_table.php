<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_milestone_closure_handoffs')) {
            return;
        }

        Schema::create('focus_zone_retention_milestone_closure_handoffs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('milestone_id');
            $table->string('handover_title', 180);
            $table->string('recipient_name', 180);
            $table->string('recipient_role', 120)->nullable();
            $table->text('handover_scope');
            $table->text('outstanding_items')->nullable();
            $table->date('handover_date')->nullable();
            $table->string('status', 30)->default('draft');
            $table->text('acknowledgement_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'fzcmch_user_idx');
            $table->index('milestone_id', 'fzcmch_mile_idx');
            $table->index('status', 'fzcmch_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_milestone_closure_handoffs');
    }
};
