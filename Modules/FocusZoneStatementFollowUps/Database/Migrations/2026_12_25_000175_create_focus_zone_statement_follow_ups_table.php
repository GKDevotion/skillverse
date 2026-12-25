<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(Schema::hasTable('focus_zone_statement_follow_ups')) return;
  Schema::create('focus_zone_statement_follow_ups',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('statement_line_id')->index('fz_sfu_line_idx');
   $table->string('action_type',30)->default('contact_supplier');
   $table->string('subject',180); $table->text('details')->nullable();
   $table->date('due_on')->nullable(); $table->string('status',20)->default('open');
   $table->dateTime('completed_at')->nullable(); $table->timestamps();
   $table->index(['user_id','status'],'fz_sfu_user_status_idx');
   $table->index(['user_id','due_on'],'fz_sfu_user_due_idx');
  });
 }
 public function down(): void { Schema::dropIfExists('focus_zone_statement_follow_ups'); }
};
