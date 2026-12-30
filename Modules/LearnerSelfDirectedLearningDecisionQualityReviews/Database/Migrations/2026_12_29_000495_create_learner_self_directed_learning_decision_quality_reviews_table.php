<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('learner_self_directed_learning_decision_quality_reviews')) {
            Schema::create('learner_self_directed_learning_decision_quality_reviews', function (Blueprint $table) {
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

                $table->index('user_id', 'sv821_user_idx');
                $table->index('status', 'sv821_status_idx');
                $table->index('created_at', 'sv821_created_idx');
            });
        }

        $this->addUserForeignKeyIfMissing();
    }

    private function addUserForeignKeyIfMissing(): void
    {
        if (!Schema::hasTable('learner_self_directed_learning_decision_quality_reviews') || !Schema::hasColumn('learner_self_directed_learning_decision_quality_reviews', 'user_id') || !Schema::hasTable('users')) {
            return;
        }

        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_self_directed_learning_decision_quality_reviews')
            ->where('CONSTRAINT_NAME', 'sv821_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (!$exists) {
            Schema::table('learner_self_directed_learning_decision_quality_reviews', function (Blueprint $table) {
                $table->foreign('user_id', 'sv821_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_self_directed_learning_decision_quality_reviews');
    }
};
