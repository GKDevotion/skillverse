<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('category_modules', function(Blueprint $t) {
  $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete(); $t->string('module_key',60);
  $t->string('label',100); $t->boolean('is_enabled')->default(true); $t->unsignedInteger('sort_order')->default(0);
  $t->json('settings')->nullable(); $t->timestamps(); $t->unique(['category_id','module_key'],'category_module_unique');
  $t->index(['category_id','is_enabled','sort_order'],'category_module_enabled_order_idx');
 }); }
 public function down(): void { Schema::dropIfExists('category_modules'); }
};
