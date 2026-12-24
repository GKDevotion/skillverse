<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructor_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 160);
            $table->string('status', 20)->default('open');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
            $table->index(['learner_id', 'status'], 'ic_learner_status_idx');
            $table->index(['instructor_id', 'status'], 'ic_instructor_status_idx');
        });

        Schema::create('instructor_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('instructor_conversations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['conversation_id', 'created_at'], 'im_conversation_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_messages');
        Schema::dropIfExists('instructor_conversations');
    }
};
