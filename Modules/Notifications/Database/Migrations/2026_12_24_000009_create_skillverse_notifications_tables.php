<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('skillverse_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 60);
            $table->string('title', 191);
            $table->text('message');
            $table->string('action_url', 2048)->nullable();
            $table->dateTime('read_at')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read_at', 'created_at'], 'sv_notif_user_read_created_idx');
        });

        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('channel', 30)->default('in_app');
            $table->string('notification_type', 60);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'channel', 'notification_type'], 'sv_notif_pref_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('skillverse_notifications');
    }
};
