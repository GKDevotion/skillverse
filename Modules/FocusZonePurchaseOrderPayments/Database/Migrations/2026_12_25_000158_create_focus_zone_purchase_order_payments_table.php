<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_purchase_order_payments')) {
            return;
        }

        Schema::create('focus_zone_purchase_order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('purchase_order_id')->index('fz_pop_order_idx');
            $table->decimal('amount', 14, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('payment_method', 40)->default('bank_transfer');
            $table->string('reference_number', 120)->nullable();
            $table->date('paid_on');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'purchase_order_id'], 'fz_pop_user_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_purchase_order_payments');
    }
};
