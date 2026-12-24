<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructor_session_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('availability_slot_id')->constrained('instructor_availability_slots')->cascadeOnDelete();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 20)->default('pending');
            $table->text('learner_message')->nullable();
            $table->text('instructor_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->unique(['availability_slot_id', 'learner_id'], 'isb_slot_learner_uq');
            $table->index(['learner_id', 'status'], 'isb_learner_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_session_bookings');
    }
};
