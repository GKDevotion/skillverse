<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('session_follow_up_resources')) {
            Schema::create('session_follow_up_resources', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->index();
                $table->unsignedBigInteger('instructor_id')->index();
                $table->string('title', 160);
                $table->text('description')->nullable();
                $table->string('resource_url', 2048);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
                $table->index(['booking_id','is_visible'], 'sfur_booking_visible_idx');
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('session_follow_up_resources');
    }
};
