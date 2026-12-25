<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_purchase_order_changes')) Schema::create('focus_zone_purchase_order_changes', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->unsignedBigInteger('purchase_order_id')->index();
   $t->string('field_name',60); $t->text('old_value')->nullable(); $t->text('new_value')->nullable();
   $t->text('reason')->nullable(); $t->timestamp('changed_at')->useCurrent(); $t->timestamps();
   $t->index(['user_id','purchase_order_id','changed_at'],'fzpoc_user_order_date_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_purchase_order_changes'); }
};
