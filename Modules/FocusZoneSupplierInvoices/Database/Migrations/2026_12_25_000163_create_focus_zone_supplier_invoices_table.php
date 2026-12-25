<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_supplier_invoices')) return;
        Schema::create('focus_zone_supplier_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('purchase_order_id')->nullable()->index('fz_si_order_idx');
            $table->string('invoice_number', 100);
            $table->string('supplier_name', 160);
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->decimal('invoice_total', 14, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('status', 24)->default('received');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'invoice_number'], 'fz_si_user_invoice_uq');
            $table->index(['user_id', 'status'], 'fz_si_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_supplier_invoices'); }
};
