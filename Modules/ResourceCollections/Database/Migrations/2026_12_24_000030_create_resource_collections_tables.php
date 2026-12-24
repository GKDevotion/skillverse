<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('resource_collections')) {
            Schema::create('resource_collections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('name', 140);
                $table->text('description')->nullable();
                $table->boolean('is_public')->default(false);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('resource_collection_items')) {
            Schema::create('resource_collection_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('collection_id')->index();
                $table->string('resource_type', 30);
                $table->unsignedBigInteger('resource_id');
                $table->string('label', 180)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->unique(['collection_id', 'resource_type', 'resource_id'], 'resource_coll_item_uq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_collection_items');
        Schema::dropIfExists('resource_collections');
    }
};
