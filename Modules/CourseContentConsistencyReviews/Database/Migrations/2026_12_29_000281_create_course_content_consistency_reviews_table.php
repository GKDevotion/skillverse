<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('course_content_consistency_reviews')) {
            return;
        }

        Schema::create('course_content_consistency_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('reference', 100)->nullable();
            $table->string('status', 30)->default('pending');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('user_id', 'sv607_user_idx');
            $table->index('status', 'sv607_status_idx');
            $table->index('due_date', 'sv607_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_content_consistency_reviews');
    }
};
