<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learning_session_quality_feedback_assessments')) {
            return;
        }

        Schema::create('learning_session_quality_feedback_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('pending');
            $table->date('reviewed_on')->nullable();
            $table->date('due_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id', 'sv665_user_idx');
            $table->index('status', 'sv665_status_idx');
            $table->index('due_on', 'sv665_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_session_quality_feedback_assessments');
    }
};
