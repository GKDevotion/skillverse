<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_statement_dispute_evidence'))return;
  Schema::create('focus_zone_statement_dispute_evidence',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('dispute_id')->index('fz_sde_dispute_idx');
   $table->string('original_name',190);$table->string('stored_path',255);
   $table->string('mime_type',100);$table->unsignedBigInteger('file_size');
   $table->timestamps();
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_statement_dispute_evidence');}
};
