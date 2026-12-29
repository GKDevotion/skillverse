<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('learning_activity_usability_assessments')) {
            return;
        }

        Schema::create('learning_activity_usability_assessments', function (Blueprint $table) {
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
            $table->index('user_id', 'sv598_user_idx');
            $table->index('status', 'sv598_status_idx');
            $table->index('due_date', 'sv598_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_activity_usability_assessments');
    }
};
