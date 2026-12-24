<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_activity_events')) {
            Schema::create('user_activity_events', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('event_type', 60)->index();
                $table->string('title', 180);
                $table->string('description', 500)->nullable();
                $table->string('target_type', 40)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'created_at'], 'user_activity_recent_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_activity_events');
    }
};
