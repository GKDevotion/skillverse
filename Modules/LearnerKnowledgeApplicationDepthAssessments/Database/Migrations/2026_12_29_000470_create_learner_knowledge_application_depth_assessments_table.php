<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('learner_knowledge_application_depth_assessments')) {
            Schema::create('learner_knowledge_application_depth_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('review_notes')->nullable();
                $table->unsignedTinyInteger('rating')->nullable();
                $table->string('status', 30)->default('pending');
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('user_id', 'sv796_user_idx');
                $table->index('status', 'sv796_status_idx');
                $table->index('created_at', 'sv796_date_idx');
            });
        }

        $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learner_knowledge_application_depth_assessments')
            ->where('CONSTRAINT_NAME', 'sv796_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learner_knowledge_application_depth_assessments') && Schema::hasColumn('learner_knowledge_application_depth_assessments', 'user_id') && !$foreignKeyExists) {
            Schema::table('learner_knowledge_application_depth_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv796_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('learner_knowledge_application_depth_assessments');
    }
};
