<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{
if(!Schema::hasTable('focus_labels'))Schema::create('focus_labels',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('name',50);$t->timestamps();$t->unique(['user_id','name'],'fl_user_name_uq');});
if(!Schema::hasTable('focus_session_label_links'))Schema::create('focus_session_label_links',function(Blueprint $t){$t->id();$t->foreignId('focus_label_id')->constrained('focus_labels')->cascadeOnDelete();$t->unsignedBigInteger('study_focus_session_id');$t->timestamps();$t->unique(['focus_label_id','study_focus_session_id'],'fsll_label_session_uq');$t->index('study_focus_session_id','fsll_session_idx');});
}public function down():void{Schema::dropIfExists('focus_session_label_links');Schema::dropIfExists('focus_labels');}};