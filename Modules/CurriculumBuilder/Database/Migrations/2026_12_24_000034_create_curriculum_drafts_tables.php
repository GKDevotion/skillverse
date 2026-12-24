<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('curriculum_drafts')) {
            Schema::create('curriculum_drafts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('instructor_id')->index();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->text('summary')->nullable();
                $table->string('level', 30)->default('beginner');
                $table->string('status', 20)->default('draft')->index();
                $table->text('admin_feedback')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
        if (!Schema::hasTable('curriculum_draft_sections')) {
            Schema::create('curriculum_draft_sections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('curriculum_draft_id')->index();
                $table->string('title', 180);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('curriculum_draft_lessons')) {
            Schema::create('curriculum_draft_lessons', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('section_id')->index();
                $table->string('title', 180);
                $table->text('summary')->nullable();
                $table->string('content_type', 20)->default('text');
                $table->longText('content')->nullable();
                $table->unsignedSmallInteger('duration_minutes')->default(5);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_draft_lessons');
        Schema::dropIfExists('curriculum_draft_sections');
        Schema::dropIfExists('curriculum_drafts');
    }
};
