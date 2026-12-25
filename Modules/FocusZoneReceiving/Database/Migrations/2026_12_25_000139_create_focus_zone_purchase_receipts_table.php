<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_purchase_receipts')) {
   Schema::create('focus_zone_purchase_receipts', function (Blueprint $t) {
    $t->id(); $t->unsignedBigInteger('user_id')->index();
    $t->unsignedBigInteger('purchase_request_id'); $t->unsignedBigInteger('inventory_item_id');
    $t->unsignedInteger('quantity_received'); $t->decimal('actual_unit_cost',12,2)->nullable();
    $t->char('currency',3)->default('INR'); $t->timestamp('received_at');
    $t->timestamps();
    $t->unique(['user_id','purchase_request_id'],'fzpr_receipt_once_uq');
    $t->index(['user_id','received_at'],'fzpr_receipt_date_idx');
   });
  }
 }
 public function down(): void { Schema::dropIfExists('focus_zone_purchase_receipts'); }
};
