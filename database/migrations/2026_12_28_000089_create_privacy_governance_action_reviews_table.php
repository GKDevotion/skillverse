<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('privacy_governance_action_reviews')) {
            return;
        }

        Schema::create('privacy_governance_action_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('Open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('user_id', 'privacy_governance_actio_user_idx');
            $table->index(['status', 'due_date'], 'privacy_governance_a_st_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_governance_action_reviews');
    }
};
