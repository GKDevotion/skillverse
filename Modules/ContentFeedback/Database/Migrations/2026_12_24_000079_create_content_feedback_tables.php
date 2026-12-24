<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('content_feedback_votes')) {
            Schema::create('content_feedback_votes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('visitor_hash', 64)->nullable()->index();
                $table->string('content_type', 30);
                $table->unsignedBigInteger('content_id');
                $table->boolean('was_helpful');
                $table->timestamps();
                $table->unique(['user_id', 'content_type', 'content_id'], 'content_vote_user_target_uq');
                $table->index(['content_type', 'content_id'], 'content_vote_target_idx');
            });
        }

        if (!Schema::hasTable('content_feedback_comments')) {
            Schema::create('content_feedback_comments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('content_type', 30);
                $table->unsignedBigInteger('content_id');
                $table->string('reason', 40)->default('other');
                $table->text('comment')->nullable();
                $table->string('status', 20)->default('new')->index();
                $table->timestamps();
                $table->index(['content_type', 'content_id'], 'content_comment_target_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('content_feedback_comments');
        Schema::dropIfExists('content_feedback_votes');
    }
};
