<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learner_learning_transfer_application_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('pending');
            $table->date('review_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id', 'sv676_user_idx');
            $table->index('status', 'sv676_status_idx');
            $table->index('review_date', 'sv676_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learner_learning_transfer_application_reviews');
    }
};
