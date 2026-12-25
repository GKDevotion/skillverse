<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_statement_dispute_reopen_requests')) {
            return;
        }

        Schema::create('focus_zone_statement_dispute_reopen_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dispute_id');
            $table->string('request_reason', 32);
            $table->text('details');
            $table->string('status', 20)->default('pending');
            $table->text('decision_note')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fz_reopen_user_status_idx');
            $table->index(['dispute_id', 'status'], 'fz_reopen_case_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_statement_dispute_reopen_requests');
    }
};
