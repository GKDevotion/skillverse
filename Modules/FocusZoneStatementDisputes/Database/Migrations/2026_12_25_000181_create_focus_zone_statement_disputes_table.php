<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('focus_zone_statement_disputes')) return;
  Schema::create('focus_zone_statement_disputes',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('statement_line_id')->index('fz_sd_line_idx');
   $table->string('case_number',40);$table->string('reason',50);
   $table->text('description');$table->string('priority',20)->default('normal');
   $table->string('status',24)->default('open');$table->date('target_resolution_on')->nullable();
   $table->timestamps();$table->softDeletes();
   $table->unique(['user_id','case_number'],'fz_sd_user_case_uq');
   $table->index(['user_id','status'],'fz_sd_user_status_idx');
  });
 }
 public function down(): void {Schema::dropIfExists('focus_zone_statement_disputes');}
};
