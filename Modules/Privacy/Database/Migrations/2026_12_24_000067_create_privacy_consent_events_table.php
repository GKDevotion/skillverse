<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('privacy_consent_events')) {
            return;
        }

        Schema::create('privacy_consent_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('visitor_token_hash', 64)->nullable()->index();
            $table->string('consent_version', 32);
            $table->boolean('essential')->default(true);
            $table->boolean('analytics')->default(false);
            $table->boolean('advertising')->default(false);
            $table->boolean('personalization')->default(false);
            $table->string('source', 30)->default('preferences');
            $table->timestamp('consented_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'privacy_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_consent_events');
    }
};
