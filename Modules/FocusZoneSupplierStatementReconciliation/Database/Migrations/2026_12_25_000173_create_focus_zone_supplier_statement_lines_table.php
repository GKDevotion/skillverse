<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('focus_zone_supplier_statement_lines')) return;
  Schema::create('focus_zone_supplier_statement_lines',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->string('supplier_name',160); $table->string('reference_number',100)->nullable();
   $table->date('statement_date'); $table->string('entry_type',20);
   $table->decimal('debit_amount',14,2)->default(0); $table->decimal('credit_amount',14,2)->default(0);
   $table->string('currency',3)->default('INR'); $table->string('description',500)->nullable();
   $table->unsignedBigInteger('invoice_id')->nullable()->index('fz_ssl_invoice_idx');
   $table->string('match_status',20)->default('unmatched');
   $table->timestamps(); $table->index(['user_id','statement_date'],'fz_ssl_user_date_idx');
   $table->index(['user_id','match_status'],'fz_ssl_user_match_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_supplier_statement_lines'); }
};
