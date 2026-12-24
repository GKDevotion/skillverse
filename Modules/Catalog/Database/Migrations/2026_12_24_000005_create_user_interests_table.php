<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('user_interests', function(Blueprint $t) {
  $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->foreignId('category_id')->constrained()->cascadeOnDelete();
  $t->string('preferred_level',30)->default('beginner'); $t->timestamps();
  $t->unique(['user_id','category_id'],'user_interest_unique'); $t->index(['category_id','preferred_level'],'interest_category_level_idx');
 }); }
 public function down(): void { Schema::dropIfExists('user_interests'); }
};
