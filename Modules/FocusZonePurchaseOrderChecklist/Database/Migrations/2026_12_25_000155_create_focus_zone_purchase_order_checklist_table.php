<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_purchase_order_checklist')) Schema::create('focus_zone_purchase_order_checklist',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('user_id')->index();$t->unsignedBigInteger('purchase_order_id')->index();
   $t->string('check_key',50);$t->string('label',160);$t->boolean('is_completed')->default(false);$t->timestamp('completed_at')->nullable();$t->text('note')->nullable();$t->timestamps();
   $t->unique(['user_id','purchase_order_id','check_key'],'fzpocl_user_order_key_uq');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_purchase_order_checklist');}
};
