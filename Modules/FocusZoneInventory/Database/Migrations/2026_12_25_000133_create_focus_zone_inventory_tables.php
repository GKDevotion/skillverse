<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_inventory_items')) Schema::create('focus_zone_inventory_items',function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('focus_zone_id')->nullable()->index();
   $t->string('item_name',150); $t->string('item_type',30)->default('equipment'); $t->unsignedInteger('quantity')->default(1);
   $t->string('unit',30)->default('piece'); $t->unsignedInteger('reorder_level')->default(0); $t->string('storage_location',120)->nullable();
   $t->text('notes')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
   $t->index(['user_id','is_active'],'fzi_user_active_idx');
  });
  if (!Schema::hasTable('focus_zone_inventory_movements')) Schema::create('focus_zone_inventory_movements',function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('inventory_item_id')->index();
   $t->string('movement_type',12); $t->unsignedInteger('quantity'); $t->string('reason',150)->nullable(); $t->date('movement_date'); $t->timestamps();
   $t->index(['user_id','movement_date'],'fzim_user_date_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_inventory_movements'); Schema::dropIfExists('focus_zone_inventory_items'); }
};
