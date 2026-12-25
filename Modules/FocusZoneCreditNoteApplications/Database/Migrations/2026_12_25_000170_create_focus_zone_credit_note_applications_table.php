<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('focus_zone_credit_note_applications')) return;
        Schema::create('focus_zone_credit_note_applications', function(Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('credit_note_id')->index('fz_cna_credit_idx');
            $table->unsignedBigInteger('invoice_id')->index('fz_cna_invoice_idx');
            $table->decimal('applied_amount',14,2);
            $table->timestamps();
            $table->unique(['user_id','credit_note_id','invoice_id'],'fz_cna_unique_pair');
            $table->index(['user_id','invoice_id'],'fz_cna_user_invoice_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_credit_note_applications'); }
};
