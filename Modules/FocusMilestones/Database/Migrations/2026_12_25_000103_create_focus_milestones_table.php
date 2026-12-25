<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_milestones')) return;
        Schema::create('focus_milestones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('title', 120);
            $table->text('description')->nullable();
            $table->unsignedInteger('target_minutes');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
            $table->index(['user_id','starts_on','ends_on'], 'focus_milestone_period_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_milestones'); }
};
