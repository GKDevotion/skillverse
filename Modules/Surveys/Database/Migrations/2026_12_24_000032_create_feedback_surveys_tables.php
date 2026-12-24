<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('platform_surveys')) {
            Schema::create('platform_surveys', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->text('description')->nullable();
                $table->json('questions');
                $table->boolean('is_active')->default(false)->index();
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('platform_survey_responses')) {
            Schema::create('platform_survey_responses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('survey_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('guest_token', 64)->nullable()->index();
                $table->json('answers');
                $table->timestamps();
                $table->unique(['survey_id', 'user_id'], 'survey_user_once_uq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_survey_responses');
        Schema::dropIfExists('platform_surveys');
    }
};
