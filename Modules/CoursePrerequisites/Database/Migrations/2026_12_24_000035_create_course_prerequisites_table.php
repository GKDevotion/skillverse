<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('course_prerequisites')) {
            Schema::create('course_prerequisites', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('course_id')->index();
                $table->unsignedBigInteger('prerequisite_course_id')->index();
                $table->boolean('is_required')->default(true);
                $table->timestamps();
                $table->unique(['course_id','prerequisite_course_id'],'course_prereq_pair_uq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_prerequisites');
    }
};
