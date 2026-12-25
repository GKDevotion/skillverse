<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_statement_dispute_escalations'))return;
  Schema::create('focus_zone_statement_dispute_escalations',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('dispute_id')->index('fz_sde_case_idx');
   $table->string('escalation_level',20);$table->string('trigger_type',30);
   $table->text('note')->nullable();$table->dateTime('escalated_at');
   $table->timestamps();$table->index(['user_id','escalated_at'],'fz_sde_user_date_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_statement_dispute_escalations');}
};
