<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_review_reminders')) {
            return;
        }

        Schema::create('focus_zone_retention_review_reminders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('fzrr_user_idx');
            $table->unsignedBigInteger('archive_id');
            $table->unsignedBigInteger('assignment_id')->nullable();
            $table->string('reminder_type', 30)->default('review_due');
            $table->date('due_on');
            $table->timestamp('recorded_at')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status'], 'fzrr_user_status_idx');
            $table->index(['user_id', 'due_on'], 'fzrr_user_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_review_reminders');
    }
};
