<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learning_session_learner_application_confidence_assessments')) {
            Schema::create('learning_session_learner_application_confidence_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180);
                $table->string('reference_code', 80)->nullable();
                $table->string('status', 40)->default('pending');
                $table->date('review_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index('user_id', 'sv765_user_idx');
                $table->index('status', 'sv765_status_idx');
                $table->index('review_date', 'sv765_date_idx');
            });
        }

        $fkExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learning_session_learner_application_confidence_assessments')
            ->where('CONSTRAINT_NAME', 'sv765_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learning_session_learner_application_confidence_assessments') && Schema::hasColumn('learning_session_learner_application_confidence_assessments', 'user_id') && !$fkExists) {
            Schema::table('learning_session_learner_application_confidence_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv765_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('learning_session_learner_application_confidence_assessments')) {
            $fkExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'learning_session_learner_application_confidence_assessments')
                ->where('CONSTRAINT_NAME', 'sv765_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if ($fkExists) {
                Schema::table('learning_session_learner_application_confidence_assessments', function (Blueprint $table) {
                    $table->dropForeign('sv765_user_fk');
                });
            }
            Schema::dropIfExists('learning_session_learner_application_confidence_assessments');
        }
    }
};
