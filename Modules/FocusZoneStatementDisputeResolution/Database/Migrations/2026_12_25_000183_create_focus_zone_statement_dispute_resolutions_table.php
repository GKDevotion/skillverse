<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_statement_dispute_resolutions'))return;
  Schema::create('focus_zone_statement_dispute_resolutions',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('dispute_id')->unique('fz_sdr_dispute_uq');
   $table->string('outcome',32);$table->text('resolution_note');
   $table->date('resolved_on');$table->timestamps();
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_statement_dispute_resolutions');}
};
