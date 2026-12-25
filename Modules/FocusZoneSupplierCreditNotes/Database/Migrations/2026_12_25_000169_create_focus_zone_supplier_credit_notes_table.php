<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_supplier_credit_notes')) return;
        Schema::create('focus_zone_supplier_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('invoice_id')->nullable()->index('fz_scn_invoice_idx');
            $table->string('credit_note_number',100);
            $table->string('supplier_name',160);
            $table->date('credit_date');
            $table->decimal('credit_total',14,2);
            $table->string('currency',3)->default('INR');
            $table->string('reason',40)->default('other');
            $table->string('status',20)->default('open');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['user_id','credit_note_number'],'fz_scn_user_number_uq');
            $table->index(['user_id','status'],'fz_scn_user_status_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_supplier_credit_notes'); }
};
