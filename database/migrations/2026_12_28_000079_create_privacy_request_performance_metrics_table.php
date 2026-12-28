<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('privacy_request_performance_metrics')) {
            return;
        }

        Schema::create('privacy_request_performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('Open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('user_id', 'privacy_request_performa_user_idx');
            $table->index(['status', 'due_date'], 'privacy_request_perf_st_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_request_performance_metrics');
    }
};
