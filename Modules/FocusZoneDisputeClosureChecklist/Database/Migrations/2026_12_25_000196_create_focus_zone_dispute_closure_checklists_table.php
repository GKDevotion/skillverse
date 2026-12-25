<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_dispute_closure_checklists')) return;

        Schema::create('focus_zone_dispute_closure_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('dispute_id');
            $table->string('item_key', 40);
            $table->string('item_label', 160);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'dispute_id', 'item_key'], 'fz_close_check_item_uq');
            $table->index(['user_id', 'dispute_id'], 'fz_close_check_case_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_dispute_closure_checklists');
    }
};
