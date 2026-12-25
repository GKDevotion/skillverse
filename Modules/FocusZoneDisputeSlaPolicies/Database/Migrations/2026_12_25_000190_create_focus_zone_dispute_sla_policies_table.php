<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_dispute_sla_policies'))return;
  Schema::create('focus_zone_dispute_sla_policies',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->string('name',120);$table->string('priority',20);
   $table->unsignedSmallInteger('response_hours');$table->unsignedSmallInteger('resolution_hours');
   $table->boolean('is_active')->default(true);$table->timestamps();
   $table->index(['user_id','is_active'],'fz_dsp_user_active_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_dispute_sla_policies');}
};
