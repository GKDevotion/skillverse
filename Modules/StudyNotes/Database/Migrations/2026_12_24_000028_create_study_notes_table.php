<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('study_notes')) {
            Schema::create('study_notes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('course_id')->nullable()->index();
                $table->unsignedBigInteger('lesson_id')->nullable()->index();
                $table->string('title', 160);
                $table->longText('body');
                $table->boolean('is_pinned')->default(false);
                $table->timestamps();
                $table->softDeletes();
                $table->index(['user_id', 'is_pinned'], 'study_notes_user_pin_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_notes');
    }
};
