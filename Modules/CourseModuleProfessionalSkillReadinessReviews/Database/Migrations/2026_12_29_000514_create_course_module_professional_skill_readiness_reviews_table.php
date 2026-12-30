<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_module_professional_skill_readiness_reviews')) {
            Schema::create('course_module_professional_skill_readiness_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180)->nullable();
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv840_user_idx');
                $table->index('status', 'sv840_status_idx');
                $table->index('created_at', 'sv840_created_idx');
            });
        }

        if (Schema::hasTable('course_module_professional_skill_readiness_reviews') && Schema::hasColumn('course_module_professional_skill_readiness_reviews', 'user_id') && Schema::hasTable('users')) {
            $foreignKeyExists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'course_module_professional_skill_readiness_reviews')
                ->where('CONSTRAINT_NAME', 'sv840_user_fk')
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$foreignKeyExists) {
                Schema::table('course_module_professional_skill_readiness_reviews', function (Blueprint $table) {
                    $table->foreign('user_id', 'sv840_user_fk')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_module_professional_skill_readiness_reviews');
    }
};
