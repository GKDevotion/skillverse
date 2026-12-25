<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_environment_items')) {
            return;
        }

        Schema::create('focus_environment_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('item_name', 140);
            $table->string('category', 30)->default('workspace');
            $table->string('details', 500)->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'is_active'], 'focus_env_user_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_environment_items');
    }
};
