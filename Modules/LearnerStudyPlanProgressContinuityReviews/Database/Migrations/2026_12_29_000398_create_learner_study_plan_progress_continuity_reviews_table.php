<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('learner_study_plan_progress_continuity_reviews')) {
            Schema::create('learner_study_plan_progress_continuity_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180);
                $table->string('reference_code', 80)->nullable();
                $table->string('status', 30)->default('draft');
                $table->date('review_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv724_user_idx');
                $table->index('status', 'sv724_status_idx');
                $table->index('review_date', 'sv724_date_idx');
            });
        }

        $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_study_plan_progress_continuity_reviews')
            ->where('CONSTRAINT_NAME', 'sv724_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learner_study_plan_progress_continuity_reviews') && ! $foreignKeyExists
            && Schema::hasColumn('learner_study_plan_progress_continuity_reviews', 'user_id')
            && Schema::hasTable('users')) {
            Schema::table('learner_study_plan_progress_continuity_reviews', function (Blueprint $table) {
                $table->foreign('user_id', 'sv724_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_study_plan_progress_continuity_reviews');
    }
};
