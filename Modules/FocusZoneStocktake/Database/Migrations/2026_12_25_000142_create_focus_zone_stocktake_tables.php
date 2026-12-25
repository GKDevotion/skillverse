<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_stocktakes')) Schema::create('focus_zone_stocktakes', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->string('title',150); $t->date('counted_on');
   $t->string('status',20)->default('draft'); $t->timestamp('applied_at')->nullable(); $t->timestamps();
   $t->index(['user_id','counted_on'],'fzst_user_date_idx');
  });
  if (!Schema::hasTable('focus_zone_stocktake_lines')) Schema::create('focus_zone_stocktake_lines', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('stocktake_id')->index();
   $t->unsignedBigInteger('inventory_item_id')->index(); $t->unsignedInteger('system_quantity');
   $t->unsignedInteger('counted_quantity')->nullable(); $t->text('note')->nullable(); $t->timestamps();
   $t->unique(['stocktake_id','inventory_item_id'],'fzst_line_item_uq');
   $t->index(['user_id','stocktake_id'],'fzst_line_owner_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_stocktake_lines'); Schema::dropIfExists('focus_zone_stocktakes'); }
};
