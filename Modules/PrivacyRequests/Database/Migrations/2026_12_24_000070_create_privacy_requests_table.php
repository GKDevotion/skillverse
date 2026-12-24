<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('privacy_requests')) {
            return;
        }

        Schema::create('privacy_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('request_type', 24);
            $table->text('details')->nullable();
            $table->string('status', 20)->default('submitted')->index();
            $table->text('admin_response')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'privacy_req_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_requests');
    }
};
