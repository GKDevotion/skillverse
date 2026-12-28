<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('focus_zone_dispute_retention_policies')) return;
  Schema::create('focus_zone_dispute_retention_policies', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('user_id')->index('fzdrp_user_idx');
   $t->string('name',120); $t->string('category',50)->default('general');
   $t->unsignedInteger('retention_days'); $t->unsignedInteger('review_interval_days')->default(90);
   $t->boolean('is_active')->default(true); $t->text('notes')->nullable(); $t->timestamps();
   $t->index(['user_id','is_active'],'fzdrp_user_active_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_dispute_retention_policies'); }
};
