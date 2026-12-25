<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_dispute_archives')) return;

        Schema::create('focus_zone_dispute_archives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dispute_id');
            $table->string('archive_reason', 32)->default('completed');
            $table->text('archive_note')->nullable();
            $table->timestamp('archived_at');
            $table->timestamp('restored_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'dispute_id'], 'fz_dispute_archive_user_case_uq');
            $table->index(['user_id', 'archived_at'], 'fz_dispute_archive_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_dispute_archives');
    }
};
