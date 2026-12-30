<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learning_activity_critical_evidence_reflection_assessments')) {
            Schema::create('learning_activity_critical_evidence_reflection_assessments', function (Blueprint $table) {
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

                $table->index('user_id', 'sv902_user_idx');
                $table->index('status', 'sv902_status_idx');
                $table->index('created_at', 'sv902_created_idx');
            });
        }

        if (Schema::hasTable('learning_activity_critical_evidence_reflection_assessments') && Schema::hasColumn('learning_activity_critical_evidence_reflection_assessments', 'user_id') && Schema::hasTable('users')) {
            $constraintExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'learning_activity_critical_evidence_reflection_assessments')
                ->where('CONSTRAINT_NAME', 'sv902_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$constraintExists) {
                Schema::table('learning_activity_critical_evidence_reflection_assessments', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv902_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_activity_critical_evidence_reflection_assessments');
    }
};
