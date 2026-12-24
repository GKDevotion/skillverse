<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('course_id');
            $table->string('course_title', 191);
            $table->string('certificate_number', 40)->unique();
            $table->string('verification_code', 64)->unique();
            $table->timestamp('issued_at');
            $table->timestamps();
            $table->unique(['user_id', 'course_id'], 'certificate_user_course_unique');
            $table->index('course_id', 'certificate_course_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_certificates');
    }
};
