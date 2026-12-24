<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('learning_projects')) {
            Schema::create('learning_projects', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('title', 191);
                $table->string('slug', 191)->unique();
                $table->text('summary');
                $table->longText('description')->nullable();
                $table->string('project_url', 2048)->nullable();
                $table->string('repository_url', 2048)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->boolean('is_public')->default(false)->index();
                $table->timestamp('reviewed_at')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->foreign('reviewed_by')->references('id')->on('users')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('learning_project_files')) {
            Schema::create('learning_project_files', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('learning_project_id');
                $table->string('disk', 40)->default('local');
                $table->string('path', 512);
                $table->string('original_name', 191);
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('size_bytes')->default(0);
                $table->timestamps();
                $table->foreign('learning_project_id')->references('id')->on('learning_projects')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_project_files');
        Schema::dropIfExists('learning_projects');
    }
};
