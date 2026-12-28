<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('privacy_notice_registers')) {
            return;
        }

        Schema::create('privacy_notice_registers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 30)->default('Open');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('user_id', 'privacy_notice_registers_user_idx');
            $table->index(['status', 'due_date'], 'privacy_notice_regis_st_due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_notice_registers');
    }
};
