<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('course_questions')) {
            Schema::create('course_questions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('course_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('title', 180);
                $table->text('body');
                $table->string('status', 20)->default('open')->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('course_question_answers')) {
            Schema::create('course_question_answers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('question_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->text('body');
                $table->boolean('is_instructor_answer')->default(false);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_question_answers');
        Schema::dropIfExists('course_questions');
    }
};
