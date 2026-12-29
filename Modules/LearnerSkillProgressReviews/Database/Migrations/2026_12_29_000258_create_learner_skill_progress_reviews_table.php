<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('learner_skill_progress_reviews')) {
            return;
        }

        Schema::create('learner_skill_progress_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('draft');
            $table->date('review_date')->nullable();
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv584_user_idx');
            $table->index('status', 'sv584_status_idx');
            $table->index('due_date', 'sv584_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_skill_progress_reviews');
    }
};
