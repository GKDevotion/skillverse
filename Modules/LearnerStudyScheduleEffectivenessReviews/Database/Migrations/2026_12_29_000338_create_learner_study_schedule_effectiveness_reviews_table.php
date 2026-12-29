<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learner_study_schedule_effectiveness_reviews')) {
            return;
        }

        Schema::create('learner_study_schedule_effectiveness_reviews', function (Blueprint $table) {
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

            $table->index('user_id', 'sv664_user_idx');
            $table->index('status', 'sv664_status_idx');
            $table->index('due_on', 'sv664_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_study_schedule_effectiveness_reviews');
    }
};
