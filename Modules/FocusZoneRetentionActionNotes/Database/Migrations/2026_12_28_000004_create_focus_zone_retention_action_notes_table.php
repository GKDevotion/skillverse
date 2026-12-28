<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_action_notes')) {
            return;
        }

        Schema::create('focus_zone_retention_action_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->text('note');
            $table->string('note_type', 20)->default('update');
            $table->timestamps();
            $table->index(['user_id', 'action_id'], 'fz_ret_note_user_action_idx');
            $table->index('created_at', 'fz_ret_note_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_notes');
    }
};
