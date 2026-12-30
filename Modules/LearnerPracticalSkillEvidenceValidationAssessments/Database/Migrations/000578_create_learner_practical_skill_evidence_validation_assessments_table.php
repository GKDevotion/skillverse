<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learner_practical_skill_evidence_validation_assessments')) {
            Schema::create('learner_practical_skill_evidence_validation_assessments', function (Blueprint $table) {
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

                $table->index('user_id', 'sv904_user_idx');
                $table->index('status', 'sv904_status_idx');
                $table->index('created_at', 'sv904_created_idx');
            });
        }

        if (Schema::hasTable('learner_practical_skill_evidence_validation_assessments') && Schema::hasColumn('learner_practical_skill_evidence_validation_assessments', 'user_id') && Schema::hasTable('users')) {
            $constraintExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'learner_practical_skill_evidence_validation_assessments')
                ->where('CONSTRAINT_NAME', 'sv904_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$constraintExists) {
                Schema::table('learner_practical_skill_evidence_validation_assessments', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv904_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_practical_skill_evidence_validation_assessments');
    }
};
