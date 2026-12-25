<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_purchase_orders')) Schema::create('focus_zone_purchase_orders',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('user_id')->index();$t->unsignedBigInteger('quote_id')->index();
   $t->unsignedBigInteger('inventory_item_id')->index();$t->unsignedBigInteger('supplier_id')->index();
   $t->string('order_number',40);$t->string('item_name',150);$t->unsignedInteger('quantity');
   $t->string('unit',30)->default('piece');$t->decimal('unit_price',12,2);$t->char('currency',3)->default('INR');
   $t->decimal('line_total',14,2);$t->date('ordered_on');$t->date('expected_on')->nullable();
   $t->string('status',20)->default('draft');$t->text('terms')->nullable();$t->timestamps();
   $t->unique(['user_id','order_number'],'fzpo_user_number_uq');
   $t->unique(['user_id','quote_id'],'fzpo_user_quote_uq');
   $t->index(['user_id','status'],'fzpo_user_status_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_purchase_orders');}
};
