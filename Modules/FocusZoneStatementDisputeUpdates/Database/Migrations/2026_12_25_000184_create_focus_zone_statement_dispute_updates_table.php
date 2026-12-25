<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_statement_dispute_updates'))return;
  Schema::create('focus_zone_statement_dispute_updates',function(Blueprint $table){
   $table->id();$table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->unsignedBigInteger('dispute_id')->index('fz_sdu_dispute_idx');
   $table->string('update_type',30);$table->text('message');
   $table->dateTime('occurred_at')->nullable();$table->timestamps();
   $table->index(['user_id','dispute_id'],'fz_sdu_user_case_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_statement_dispute_updates');}
};
