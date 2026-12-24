<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructor_session_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('instructor_session_bookings')->cascadeOnDelete();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('feedback')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
            $table->index(['instructor_id', 'is_public'], 'isf_instructor_public_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_session_feedback');
    }
};
