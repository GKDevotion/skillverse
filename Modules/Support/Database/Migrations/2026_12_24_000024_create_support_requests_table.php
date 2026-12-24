<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('support_requests')) {
            Schema::create('support_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('guest_email', 191)->nullable();
                $table->string('subject', 191);
                $table->string('category', 40)->default('general');
                $table->longText('message');
                $table->string('status', 20)->default('open')->index();
                $table->string('priority', 20)->default('normal');
                $table->longText('admin_reply')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                $table->foreign('assigned_to')->references('id')->on('users')->nullOnDelete();
                $table->index(['status', 'created_at'], 'support_status_created_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};
