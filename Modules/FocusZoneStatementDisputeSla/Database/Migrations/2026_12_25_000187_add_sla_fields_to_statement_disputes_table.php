<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(!Schema::hasTable('focus_zone_statement_disputes'))return;
  Schema::table('focus_zone_statement_disputes',function(Blueprint $table){
   if(!Schema::hasColumn('focus_zone_statement_disputes','response_due_at'))$table->dateTime('response_due_at')->nullable();
   if(!Schema::hasColumn('focus_zone_statement_disputes','resolution_due_at'))$table->dateTime('resolution_due_at')->nullable();
   if(!Schema::hasColumn('focus_zone_statement_disputes','sla_priority'))$table->string('sla_priority',20)->default('standard');
  });
 }
 public function down():void{
  if(!Schema::hasTable('focus_zone_statement_disputes'))return;
  Schema::table('focus_zone_statement_disputes',function(Blueprint $table){
   foreach(['response_due_at','resolution_due_at','sla_priority'] as $column)if(Schema::hasColumn('focus_zone_statement_disputes',$column))$table->dropColumn($column);
  });
 }
};
