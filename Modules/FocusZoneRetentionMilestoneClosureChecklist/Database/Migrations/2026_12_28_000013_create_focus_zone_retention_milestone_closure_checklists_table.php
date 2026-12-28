<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(!Schema::hasTable('focus_zone_retention_milestone_closure_checklists')) Schema::create('focus_zone_retention_milestone_closure_checklists',function(Blueprint $table){
   $table->id(); $table->unsignedBigInteger('user_id'); $table->unsignedBigInteger('milestone_id');
   $table->string('item_title',180); $table->boolean('is_complete')->default(false); $table->text('evidence_note')->nullable(); $table->timestamp('completed_at')->nullable();
   $table->timestamps();
  });
  $indexes=collect(Schema::getIndexes('focus_zone_retention_milestone_closure_checklists'))->pluck('name')->all();
  foreach(['user_id'=>'fz_m80_user_idx','milestone_id'=>'fz_m80_mile_idx'] as $column=>$name) {
   if(!in_array($name,$indexes,true)) Schema::table('focus_zone_retention_milestone_closure_checklists',function(Blueprint $b) use($column,$name){$b->index($column,$name);});
  }
 }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_closure_checklists'); }
};
