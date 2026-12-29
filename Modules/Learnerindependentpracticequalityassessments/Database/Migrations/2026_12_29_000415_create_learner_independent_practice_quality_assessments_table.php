<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learner_independent_practice_quality_assessments')) {
            Schema::create('learner_independent_practice_quality_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180);
                $table->string('reference_code', 80)->nullable();
                $table->string('status', 40)->default('pending');
                $table->date('review_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index('user_id', 'sv741_user_idx');
                $table->index('status', 'sv741_status_idx');
                $table->index('review_date', 'sv741_date_idx');
            });
        }

        $fkExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_independent_practice_quality_assessments')
            ->where('CONSTRAINT_NAME', 'sv741_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learner_independent_practice_quality_assessments') && Schema::hasColumn('learner_independent_practice_quality_assessments', 'user_id') && !$fkExists) {
            Schema::table('learner_independent_practice_quality_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv741_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_independent_practice_quality_assessments');
    }
};
