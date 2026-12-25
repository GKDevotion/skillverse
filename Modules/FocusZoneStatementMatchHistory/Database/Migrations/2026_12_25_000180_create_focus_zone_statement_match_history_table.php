<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('focus_zone_statement_match_history')) return;
  Schema::create('focus_zone_statement_match_history',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('statement_line_id')->index('fz_smh_line_idx');
   $table->unsignedBigInteger('invoice_id')->nullable()->index('fz_smh_invoice_idx');
   $table->string('action',30); $table->string('old_status',20)->nullable();
   $table->string('new_status',20)->nullable(); $table->text('note')->nullable();
   $table->timestamps(); $table->index(['user_id','created_at'],'fz_smh_user_date_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_statement_match_history'); }
};
