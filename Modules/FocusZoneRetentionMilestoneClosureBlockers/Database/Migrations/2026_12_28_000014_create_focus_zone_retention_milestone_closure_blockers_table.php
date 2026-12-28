<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(!Schema::hasTable('focus_zone_retention_milestone_closure_blockers')) Schema::create('focus_zone_retention_milestone_closure_blockers',function(Blueprint $table){
   $table->id(); $table->unsignedBigInteger('user_id'); $table->unsignedBigInteger('milestone_id');
   $table->string('blocker_title',180); $table->text('description')->nullable(); $table->string('severity',16)->default('medium'); $table->string('status',24)->default('open'); $table->string('owner_name',150)->nullable(); $table->date('target_resolution_on')->nullable(); $table->text('resolution_note')->nullable(); $table->timestamps();
  });
  $indexes=collect(Schema::getIndexes('focus_zone_retention_milestone_closure_blockers'))->pluck('name')->all();
  foreach(['user_id'=>'fz_m81_user_idx','milestone_id'=>'fz_m81_mile_idx'] as $column=>$name)
   if(!in_array($name,$indexes,true)) Schema::table('focus_zone_retention_milestone_closure_blockers',function(Blueprint $b) use($column,$name){$b->index($column,$name);});
 }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_closure_blockers'); }
};
