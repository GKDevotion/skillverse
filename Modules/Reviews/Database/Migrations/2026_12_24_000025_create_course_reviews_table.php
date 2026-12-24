<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('course_reviews')) {
            Schema::create('course_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('course_id');
                $table->unsignedTinyInteger('rating');
                $table->string('title', 191)->nullable();
                $table->text('review')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->boolean('is_verified_enrolment')->default(false);
                $table->unsignedBigInteger('moderated_by')->nullable();
                $table->timestamp('moderated_at')->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('moderated_by')->references('id')->on('users')->nullOnDelete();
                $table->unique(['user_id', 'course_id'], 'course_review_user_course_uq');
                $table->index(['course_id', 'status'], 'course_review_course_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_reviews');
    }
};
