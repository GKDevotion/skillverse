<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('learning_paths')) {
            Schema::create('learning_paths', function (Blueprint $table) {
                $table->id();
                $table->string('title', 191);
                $table->string('slug', 191)->unique();
                $table->text('description')->nullable();
                $table->string('level', 30)->default('all');
                $table->boolean('is_published')->default(false)->index();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('learning_path_items')) {
            Schema::create('learning_path_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('learning_path_id');
                $table->unsignedBigInteger('course_id');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->foreign('learning_path_id')->references('id')->on('learning_paths')->cascadeOnDelete();
                $table->unique(['learning_path_id', 'course_id'], 'learning_path_course_uq');
                $table->index(['learning_path_id', 'sort_order'], 'learning_path_order_idx');
            });
        }

        if (!Schema::hasTable('user_learning_paths')) {
            Schema::create('user_learning_paths', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('learning_path_id');
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('learning_path_id')->references('id')->on('learning_paths')->cascadeOnDelete();
                $table->unique(['user_id', 'learning_path_id'], 'user_learning_path_uq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_learning_paths');
        Schema::dropIfExists('learning_path_items');
        Schema::dropIfExists('learning_paths');
    }
};
