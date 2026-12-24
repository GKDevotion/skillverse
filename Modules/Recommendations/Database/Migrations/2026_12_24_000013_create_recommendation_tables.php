<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('recommendation_impressions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('item_type', 40);
            $table->unsignedBigInteger('item_id');
            $table->string('reason', 80)->nullable();
            $table->date('shown_on');
            $table->timestamps();
            $table->index(['user_id', 'shown_on']);
            $table->index(['item_type', 'item_id']);
        });
        Schema::create('user_recommendation_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('personalization_enabled')->default(true);
            $table->timestamps();
            $table->unique('user_id', 'user_recommendation_user_unique');
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_recommendation_preferences');
        Schema::dropIfExists('recommendation_impressions');
    }
};
