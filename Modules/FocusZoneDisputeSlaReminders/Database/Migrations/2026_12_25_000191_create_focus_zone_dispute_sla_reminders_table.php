<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_dispute_sla_reminders'))return;
  Schema::create('focus_zone_dispute_sla_reminders',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('dispute_id')->index('fz_dsr_case_idx');
   $table->string('reminder_type',24);$table->dateTime('due_at');
   $table->dateTime('recorded_at');$table->string('status',20)->default('recorded');
   $table->text('note')->nullable();$table->timestamps();
   $table->unique(['user_id','dispute_id','reminder_type','due_at'],'fz_dsr_dedupe_uq');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_dispute_sla_reminders');}
};
