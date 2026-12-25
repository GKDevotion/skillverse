<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {if(!Schema::hasTable('weekly_focus_plans'))Schema::create('weekly_focus_plans',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->unsignedTinyInteger('weekday');$t->unsignedSmallInteger('target_minutes')->default(60);$t->timestamps();$t->unique(['user_id','weekday'],'wfp_user_day_uq');});}
 public function down():void {Schema::dropIfExists('weekly_focus_plans');}
};