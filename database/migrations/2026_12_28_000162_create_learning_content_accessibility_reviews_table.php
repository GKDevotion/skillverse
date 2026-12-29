<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('learning_content_accessibility_reviews')) {
            return;
        }

        Schema::create('learning_content_accessibility_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('idx_learning_content_a_user');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'status'], 'idx_learning_conten_usr_status');
            $table->index('due_date', 'idx_learning_content_a_due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_content_accessibility_reviews');
    }
};
