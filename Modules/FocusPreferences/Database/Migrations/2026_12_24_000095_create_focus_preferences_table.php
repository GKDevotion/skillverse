<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('focus_preferences')) {
            Schema::create('focus_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->unsignedSmallInteger('focus_minutes')->default(25);
                $table->unsignedSmallInteger('short_break_minutes')->default(5);
                $table->unsignedSmallInteger('long_break_minutes')->default(15);
                $table->unsignedTinyInteger('sessions_before_long_break')->default(4);
                $table->boolean('sound_enabled')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_preferences');
    }
};
