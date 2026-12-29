<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('learning_session_skill_application_readiness_assessments')) {
            Schema::create('learning_session_skill_application_readiness_assessments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('review_notes')->nullable();
                $table->unsignedTinyInteger('rating')->nullable();
                $table->string('status', 30)->default('pending');
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('user_id', 'sv805_user_idx');
                $table->index('status', 'sv805_status_idx');
                $table->index('created_at', 'sv805_date_idx');
            });
        }

        $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'learning_session_skill_application_readiness_assessments')
            ->where('CONSTRAINT_NAME', 'sv805_user_fk')
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if (Schema::hasTable('learning_session_skill_application_readiness_assessments') && Schema::hasColumn('learning_session_skill_application_readiness_assessments', 'user_id') && !$foreignKeyExists) {
            Schema::table('learning_session_skill_application_readiness_assessments', function (Blueprint $table) {
                $table->foreign('user_id', 'sv805_user_fk')
                    ->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void {
        Schema::dropIfExists('learning_session_skill_application_readiness_assessments');
    }
};
