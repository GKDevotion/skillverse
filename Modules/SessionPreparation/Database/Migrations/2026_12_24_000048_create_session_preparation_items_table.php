<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('session_preparation_items')) {
            Schema::create('session_preparation_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->unsignedBigInteger('instructor_id')->index();
                $table->unsignedBigInteger('learner_id')->index();
                $table->string('title', 160);
                $table->text('instructions')->nullable();
                $table->boolean('is_completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->index(['booking_id','learner_id'], 'spi_booking_learner_idx');
            });
        }
    }
    public function down(): void { Schema::dropIfExists('session_preparation_items'); }
};
