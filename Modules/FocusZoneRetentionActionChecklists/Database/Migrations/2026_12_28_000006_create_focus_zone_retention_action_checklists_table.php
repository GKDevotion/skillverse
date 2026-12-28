<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_action_checklists')) {
            return;
        }

        Schema::create('focus_zone_retention_action_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('action_id');
            $table->string('item_title', 180);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'action_id'], 'fz_ret_check_user_action_idx');
            $table->index(['action_id', 'is_completed'], 'fz_ret_check_action_done_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_action_checklists');
    }
};
