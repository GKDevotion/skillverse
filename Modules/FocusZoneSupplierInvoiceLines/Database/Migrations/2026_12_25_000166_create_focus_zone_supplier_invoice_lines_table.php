<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_supplier_invoice_lines')) return;
        Schema::create('focus_zone_supplier_invoice_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('invoice_id')->index('fz_sil_invoice_idx');
            $table->string('description', 240);
            $table->decimal('quantity', 14, 3)->default(1);
            $table->string('unit', 40)->nullable();
            $table->decimal('unit_price', 14, 2);
            $table->decimal('line_total', 14, 2);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'invoice_id'], 'fz_sil_user_invoice_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_supplier_invoice_lines'); }
};
