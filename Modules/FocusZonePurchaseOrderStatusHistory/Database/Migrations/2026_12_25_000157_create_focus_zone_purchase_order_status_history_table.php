<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_purchase_order_status_history')) {
            return;
        }

        Schema::create('focus_zone_purchase_order_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('purchase_order_id')->index('fz_posh_order_idx');
            $table->string('old_status', 40)->nullable();
            $table->string('new_status', 40);
            $table->text('reason')->nullable();
            $table->timestamp('changed_at')->useCurrent();
            $table->timestamps();
            $table->index(['user_id', 'purchase_order_id'], 'fz_posh_user_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_purchase_order_status_history');
    }
};
