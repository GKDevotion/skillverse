<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('distraction_categories')) return;
        Schema::create('distraction_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 80);
            $table->string('color', 7)->default('#6c757d');
            $table->timestamps();
            $table->unique(['user_id','name'], 'distraction_cat_user_name_uq');
        });
    }
    public function down(): void { Schema::dropIfExists('distraction_categories'); }
};
