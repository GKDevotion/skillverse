<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('distraction_recovery_actions')) return;
        Schema::create('distraction_recovery_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('distraction_log_id')->nullable()->index();
            $table->string('action_taken',160);
            $table->unsignedSmallInteger('return_to_focus_minutes')->nullable();
            $table->text('reflection')->nullable();
            $table->timestamp('recorded_at')->index();
            $table->timestamps();
            $table->index(['user_id','recorded_at'],'distraction_recovery_user_date_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('distraction_recovery_actions'); }
};
