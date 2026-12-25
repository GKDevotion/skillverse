<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_invoice_payment_allocations')) return;
        Schema::create('focus_zone_invoice_payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('invoice_id')->index('fz_ipa_invoice_idx');
            $table->unsignedBigInteger('payment_id')->index('fz_ipa_payment_idx');
            $table->decimal('allocated_amount',14,2);
            $table->timestamps();
            $table->unique(['user_id','invoice_id','payment_id'],'fz_ipa_unique_pair');
            $table->index(['user_id','invoice_id'],'fz_ipa_user_invoice_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_invoice_payment_allocations'); }
};
