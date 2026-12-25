<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_environment_checks')) {
            return;
        }

        Schema::create('focus_environment_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->date('checked_on')->index();
            $table->unsignedSmallInteger('items_checked')->default(0);
            $table->unsignedSmallInteger('items_total')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'checked_on'], 'focus_env_user_day_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_environment_checks');
    }
};
