<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_routines')) {
            return;
        }

        Schema::create('focus_routines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 120);
            $table->string('purpose', 180)->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(25);
            $table->json('steps')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('times_completed')->default(0);
            $table->timestamp('last_completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'is_active'], 'focus_routines_user_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_routines');
    }
};
