<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('distraction_strategies')) return;
        Schema::create('distraction_strategies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('title',120);
            $table->text('description')->nullable();
            $table->string('strategy_type',30)->default('general');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['user_id','is_active'],'distraction_strategy_active_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('distraction_strategies'); }
};
