<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('instructor_session_notes')) {
            Schema::create('instructor_session_notes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->unique();
                $table->unsignedBigInteger('instructor_id')->index();
                $table->text('notes');
                $table->boolean('learner_visible')->default(false);
                $table->timestamps();
                $table->index(['instructor_id', 'updated_at'], 'isn_instructor_updated_idx');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('instructor_session_notes'); }
};
