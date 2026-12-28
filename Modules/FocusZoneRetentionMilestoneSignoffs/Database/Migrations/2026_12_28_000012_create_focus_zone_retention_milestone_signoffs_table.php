<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if(!Schema::hasTable('focus_zone_retention_milestone_signoffs')) Schema::create('focus_zone_retention_milestone_signoffs',function(Blueprint $table){
   $table->id(); $table->unsignedBigInteger('user_id'); $table->unsignedBigInteger('milestone_id');
   $table->string('reviewer_name',150); $table->string('reviewer_role',120)->nullable(); $table->date('requested_on'); $table->string('status',32)->default('requested'); $table->text('response_note')->nullable(); $table->date('responded_on')->nullable();
   $table->timestamps();
  });
  $indexes=collect(Schema::getIndexes('focus_zone_retention_milestone_signoffs'))->pluck('name')->all();
  foreach(['user_id'=>'fz_m80_user_idx','milestone_id'=>'fz_m80_mile_idx'] as $column=>$name) {
   if(!in_array($name,$indexes,true)) Schema::table('focus_zone_retention_milestone_signoffs',function(Blueprint $b) use($column,$name){$b->index($column,$name);});
  }
 }
 public function down(): void { Schema::dropIfExists('focus_zone_retention_milestone_signoffs'); }
};
