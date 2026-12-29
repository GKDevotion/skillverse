<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learner_practice_skill_improvement_evidence_assessments')) {
            Schema::create('learner_practice_skill_improvement_evidence_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('user_id', 'sv814_user_idx');
                $table->index('status', 'sv814_status_idx');
                $table->index('created_at', 'sv814_created_idx');
            });
        }

        $this->addUserForeignKeyIfMissing();
    }

    private function addUserForeignKeyIfMissing(): void
    {
        if (!Schema::hasTable('learner_practice_skill_improvement_evidence_assessments') || !Schema::hasColumn('learner_practice_skill_improvement_evidence_assessments', 'user_id')) {
            return;
        }

        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_practice_skill_improvement_evidence_assessments')
            ->where('CONSTRAINT_NAME', 'sv814_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (!$exists && Schema::hasTable('users')) {
            Schema::table('learner_practice_skill_improvement_evidence_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv814_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_practice_skill_improvement_evidence_assessments');
    }
};
