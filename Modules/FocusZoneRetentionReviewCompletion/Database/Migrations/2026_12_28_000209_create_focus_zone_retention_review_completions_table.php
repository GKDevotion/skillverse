<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_review_completions')) {
            return;
        }

        Schema::create('focus_zone_retention_review_completions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index('fzrrc_user_idx');
            $table->unsignedBigInteger('archive_id');
            $table->unsignedBigInteger('assignment_id')->nullable();
            $table->date('reviewed_on');
            $table->string('outcome', 30);
            $table->text('findings')->nullable();
            $table->date('next_review_on')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'reviewed_on'], 'fzrrc_user_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_review_completions');
    }
};
