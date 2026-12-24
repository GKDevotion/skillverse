<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('saved_items')) {
            Schema::create('saved_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('item_type', 40);
                $table->unsignedBigInteger('item_id');
                $table->string('label', 191)->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                $table->unique(['user_id', 'item_type', 'item_id'], 'saved_items_user_target_uq');
                $table->index(['item_type', 'item_id'], 'saved_items_target_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_items');
    }
};
