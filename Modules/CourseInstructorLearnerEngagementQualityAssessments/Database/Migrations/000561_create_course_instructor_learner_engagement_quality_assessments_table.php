<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_instructor_learner_engagement_quality_assessments')) {
            Schema::create('course_instructor_learner_engagement_quality_assessments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180);
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('user_id', 'sv887_user_idx');
                $table->index('status', 'sv887_status_idx');
                $table->index('created_at', 'sv887_created_idx');
            });
        }

        if (Schema::hasTable('course_instructor_learner_engagement_quality_assessments') && Schema::hasColumn('course_instructor_learner_engagement_quality_assessments', 'user_id') && Schema::hasTable('users')) {
            $constraintExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'course_instructor_learner_engagement_quality_assessments')
                ->where('CONSTRAINT_NAME', 'sv887_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$constraintExists) {
                Schema::table('course_instructor_learner_engagement_quality_assessments', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv887_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_instructor_learner_engagement_quality_assessments');
    }
};
