<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('focus_session_reflections')) {
            Schema::create('focus_session_reflections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('study_focus_session_id')->unique();
                $table->unsignedTinyInteger('focus_rating');
                $table->string('mood', 24)->nullable();
                $table->text('reflection')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'created_at'], 'fsr_user_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_session_reflections');
    }
};
