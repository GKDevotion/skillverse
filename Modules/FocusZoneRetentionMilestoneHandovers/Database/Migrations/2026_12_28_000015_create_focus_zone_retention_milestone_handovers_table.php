<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(!Schema::hasTable('focus_zone_retention_milestone_handovers')) Schema::create('focus_zone_retention_milestone_handovers',function(Blueprint $table){
   $table->id(); $table->unsignedBigInteger('user_id'); $table->unsignedBigInteger('milestone_id');
   $table->string('handover_to',150); $table->string('handover_role',120)->nullable(); $table->date('handover_on'); $table->text('scope_summary'); $table->string('handover_status',24)->default('planned'); $table->text('acknowledgement_note')->nullable(); $table->timestamps();
  });
  $indexes=collect(Schema::getIndexes('focus_zone_retention_milestone_handovers'))->pluck('name')->all();
  foreach(['user_id'=>'fz_m81_user_idx','milestone_id'=>'fz_m81_mile_idx'] as $column=>$name)
   if(!in_array($name,$indexes,true)) Schema::table('focus_zone_retention_milestone_handovers',function(Blueprint $b) use($column,$name){$b->index($column,$name);});
 }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_handovers'); }
};
