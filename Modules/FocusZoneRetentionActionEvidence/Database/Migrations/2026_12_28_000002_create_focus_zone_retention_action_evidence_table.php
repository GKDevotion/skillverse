<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_action_evidence')) {
            return;
        }

        Schema::create('focus_zone_retention_action_evidence', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->string('original_name', 255);
            $table->string('stored_path', 500);
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->string('disk', 40)->default('local');
            $table->timestamps();
            $table->index(['user_id', 'action_id'], 'fz_ret_evidence_user_action_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_evidence');
    }
};
