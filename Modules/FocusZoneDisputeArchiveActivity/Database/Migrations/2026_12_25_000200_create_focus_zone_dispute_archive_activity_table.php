<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_dispute_archive_activity')) return;

        Schema::create('focus_zone_dispute_archive_activity', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('archive_id');
            $table->unsignedBigInteger('dispute_id');
            $table->string('action', 20);
            $table->string('reason', 32)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->index(['user_id', 'archive_id'], 'fz_archive_activity_owner_idx');
            $table->index(['user_id', 'occurred_at'], 'fz_archive_activity_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_dispute_archive_activity');
    }
};
