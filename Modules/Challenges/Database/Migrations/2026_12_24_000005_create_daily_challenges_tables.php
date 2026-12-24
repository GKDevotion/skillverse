<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('daily_challenges', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191);
            $table->string('slug', 191)->unique();
            $table->text('description');
            $table->string('challenge_type', 40)->default('learning');
            $table->unsignedSmallInteger('points_reward')->default(10);
            $table->date('available_from')->index();
            $table->date('available_until')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('challenge_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained('daily_challenges')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('completed_at')->useCurrent();
            $table->timestamps();
            $table->unique(['challenge_id', 'user_id'], 'challenge_user_unique');
            $table->index(['user_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_completions');
        Schema::dropIfExists('daily_challenges');
    }
};
