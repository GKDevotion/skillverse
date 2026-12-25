<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  if(!Schema::hasTable('focus_zone_purchase_requests')) Schema::create('focus_zone_purchase_requests',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('user_id')->index();$t->unsignedBigInteger('inventory_item_id')->nullable()->index();
   $t->unsignedBigInteger('supplier_id')->nullable()->index();$t->string('item_name',150);$t->unsignedInteger('quantity')->default(1);
   $t->string('unit',30)->default('piece');$t->decimal('estimated_unit_cost',12,2)->nullable();$t->char('currency',3)->default('INR');
   $t->date('needed_by')->nullable();$t->string('status',20)->default('requested');$t->text('notes')->nullable();$t->timestamps();
   $t->index(['user_id','status'],'fzpr_user_status_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_purchase_requests');}
};
