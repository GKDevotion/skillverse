<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('focus_zone_suppliers')) Schema::create('focus_zone_suppliers',function(Blueprint $t){
   $t->id(); $t->unsignedBigInteger('user_id')->index(); $t->string('supplier_name',150); $t->string('contact_name',120)->nullable();
   $t->string('email',191)->nullable(); $t->string('phone',40)->nullable(); $t->string('website',255)->nullable();
   $t->text('notes')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps();
   $t->index(['user_id','is_active'],'fzs_user_active_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_suppliers'); }
};
