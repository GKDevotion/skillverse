<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_supplier_invoice_history')) return;
        Schema::create('focus_zone_supplier_invoice_history', function(Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('invoice_id')->index('fz_sih_invoice_idx');
            $table->string('old_status',24)->nullable();
            $table->string('new_status',24);
            $table->text('note')->nullable();
            $table->timestamp('changed_at')->useCurrent();
            $table->timestamps();
            $table->index(['user_id','invoice_id'],'fz_sih_user_invoice_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_supplier_invoice_history'); }
};
