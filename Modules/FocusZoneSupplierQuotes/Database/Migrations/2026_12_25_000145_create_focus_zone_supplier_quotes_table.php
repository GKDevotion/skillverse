<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_supplier_quotes')) Schema::create('focus_zone_supplier_quotes',function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('inventory_item_id')->index();
   $t->unsignedBigInteger('supplier_id')->index(); $t->string('quoted_item_name',150);
   $t->decimal('unit_price',12,2); $t->char('currency',3)->default('INR');
   $t->unsignedInteger('minimum_quantity')->default(1); $t->date('quoted_on'); $t->date('valid_until')->nullable();
   $t->string('reference_number',100)->nullable(); $t->text('terms')->nullable();
   $t->string('status',20)->default('pending'); $t->timestamp('decision_at')->nullable(); $t->timestamps();
   $t->index(['user_id','inventory_item_id','status'],'fzsq_item_status_idx');
   $t->index(['user_id','valid_until'],'fzsq_user_validity_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_supplier_quotes'); }
};
