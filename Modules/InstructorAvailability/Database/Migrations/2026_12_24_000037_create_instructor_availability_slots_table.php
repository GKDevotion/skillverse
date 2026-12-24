<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructor_availability_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->string('meeting_type', 20)->default('online');
            $table->string('meeting_url', 2048)->nullable();
            $table->string('status', 20)->default('open');
            $table->text('instructor_note')->nullable();
            $table->timestamps();
            $table->index(['instructor_id', 'starts_at'], 'ias_instructor_start_idx');
            $table->index(['status', 'starts_at'], 'ias_status_start_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_availability_slots');
    }
};
