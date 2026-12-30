<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learner_independent_learning_strategy_adaptation_assessments')) {
            Schema::create('learner_independent_learning_strategy_adaptation_assessments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv841_user_idx');
                $table->index('status', 'sv841_status_idx');
                $table->index('created_at', 'sv841_created_idx');
            });
        }

        if (Schema::hasTable('learner_independent_learning_strategy_adaptation_assessments') && Schema::hasColumn('learner_independent_learning_strategy_adaptation_assessments', 'user_id') && Schema::hasTable('users')) {
            $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'learner_independent_learning_strategy_adaptation_assessments')
                ->where('CONSTRAINT_NAME', 'sv841_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$foreignKeyExists) {
                Schema::table('learner_independent_learning_strategy_adaptation_assessments', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv841_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_independent_learning_strategy_adaptation_assessments');
    }
};
