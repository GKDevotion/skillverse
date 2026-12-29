<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('course_lesson_outcome_achievement_assessments')) {
            Schema::create('course_lesson_outcome_achievement_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180);
                $table->string('reference_code', 80)->nullable();
                $table->string('status', 30)->default('draft');
                $table->date('review_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv703_user_idx');
                $table->index('status', 'sv703_status_idx');
                $table->index('review_date', 'sv703_date_idx');
            });
        }

        $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'course_lesson_outcome_achievement_assessments')
            ->where('CONSTRAINT_NAME', 'sv703_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('course_lesson_outcome_achievement_assessments') && ! $foreignKeyExists
            && Schema::hasColumn('course_lesson_outcome_achievement_assessments', 'user_id')
            && Schema::hasTable('users')) {
            Schema::table('course_lesson_outcome_achievement_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv703_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_lesson_outcome_achievement_assessments');
    }
};
