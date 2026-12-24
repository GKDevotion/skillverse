<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('instructor_profiles')) {
            Schema::create('instructor_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('public_name', 120)->nullable();
                $table->string('headline', 160)->nullable();
                $table->text('bio')->nullable();
                $table->string('expertise', 500)->nullable();
                $table->string('website_url', 2048)->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->timestamps();
            });
        } else {
            Schema::table('instructor_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('instructor_profiles', 'public_name')) {
                    $table->string('public_name', 120)->nullable();
                }
                if (!Schema::hasColumn('instructor_profiles', 'website_url')) {
                    $table->string('website_url', 2048)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // This migration may extend a table owned by the Identity module.
        // Intentionally leave the shared instructor_profiles table intact.
    }
};
