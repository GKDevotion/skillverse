<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  if(Schema::hasTable('focus_zone_dispute_retention_assignments'))return;
  Schema::create('focus_zone_dispute_retention_assignments',function(Blueprint $t){
   $t->id();$t->unsignedBigInteger('user_id')->index('fzdra_user_idx');$t->unsignedBigInteger('archive_id');$t->unsignedBigInteger('policy_id');
   $t->timestamp('assigned_at');$t->unsignedBigInteger('assigned_by')->nullable();$t->text('notes')->nullable();$t->timestamps();
   $t->unique(['user_id','archive_id'],'fzdra_user_archive_uq');$t->index(['user_id','policy_id'],'fzdra_user_policy_idx');
  });
 }
 public function down():void{Schema::dropIfExists('focus_zone_dispute_retention_assignments');}
};
