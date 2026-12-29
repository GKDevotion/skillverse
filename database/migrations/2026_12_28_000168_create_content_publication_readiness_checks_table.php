<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('content_publication_readiness_checks')) {
            return;
        }

        Schema::create('content_publication_readiness_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 40)->default('open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv454_user_idx');
            $table->index(['user_id', 'status'], 'sv454_status_idx');
            $table->index('due_date', 'sv454_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_publication_readiness_checks');
    }
};
