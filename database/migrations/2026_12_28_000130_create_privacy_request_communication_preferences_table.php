<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('privacy_request_communication_preferences')) {
            return;
        }

        Schema::create('privacy_request_communication_preferences', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 24)->default('draft');
            $table->date('due_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv406usr_idx');
            $table->index('status', 'sv406sts_idx');
            $table->index('due_date', 'sv406due_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_request_communication_preferences');
    }
};
