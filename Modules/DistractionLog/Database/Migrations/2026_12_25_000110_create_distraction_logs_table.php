<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('distraction_logs')) return;
        Schema::create('distraction_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('study_focus_session_id')->nullable()->index();
            $table->unsignedBigInteger('distraction_category_id')->nullable()->index();
            $table->string('category_name',80)->nullable();
            $table->string('description',500)->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(0);
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
            $table->index(['user_id','occurred_at'],'distraction_user_occurred_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('distraction_logs'); }
};
