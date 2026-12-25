<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if (!Schema::hasTable('focus_session_templates')) Schema::create('focus_session_templates', function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('name',80);$t->string('purpose',160)->nullable();$t->unsignedSmallInteger('duration_minutes')->default(25);$t->timestamps();$t->index(['user_id','created_at'],'fst_user_created_idx');});}
 public function down(): void {Schema::dropIfExists('focus_session_templates');}
};