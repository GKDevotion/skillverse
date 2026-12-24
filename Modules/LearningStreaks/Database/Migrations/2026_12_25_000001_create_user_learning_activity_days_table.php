<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_learning_activity_days')) {
            Schema::create('user_learning_activity_days', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->date('activity_date');
                $table->unsignedInteger('activity_count')->default(1);
                $table->string('source_type', 40)->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'activity_date'], 'ulad_user_date_uq');
                $table->index(['activity_date', 'user_id'], 'ulad_date_user_idx');
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('user_learning_activity_days');
    }
};
