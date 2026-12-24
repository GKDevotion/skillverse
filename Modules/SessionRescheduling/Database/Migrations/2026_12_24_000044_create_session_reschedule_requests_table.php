<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('session_reschedule_requests')) {
            Schema::create('session_reschedule_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->unsignedBigInteger('requester_id')->index();
                $table->dateTime('proposed_starts_at');
                $table->dateTime('proposed_ends_at')->nullable();
                $table->string('reason', 500)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->text('response_note')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->timestamps();
                $table->index(['booking_id','status'], 'srr_booking_status_idx');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('session_reschedule_requests'); }
};
