<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('learner_knowledge_application_confidence_reviews')) {
            Schema::create('learner_knowledge_application_confidence_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180);
                $table->string('reference_code', 80)->nullable();
                $table->string('status', 30)->default('draft');
                $table->date('review_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv696_user_idx');
                $table->index('status', 'sv696_status_idx');
                $table->index('review_date', 'sv696_date_idx');
            });
        }

        $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_knowledge_application_confidence_reviews')
            ->where('CONSTRAINT_NAME', 'sv696_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learner_knowledge_application_confidence_reviews') && ! $foreignKeyExists
            && Schema::hasColumn('learner_knowledge_application_confidence_reviews', 'user_id')
            && Schema::hasTable('users')) {
            Schema::table('learner_knowledge_application_confidence_reviews', function (Blueprint $table) {
                $table->foreign('user_id', 'sv696_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_knowledge_application_confidence_reviews');
    }
};
