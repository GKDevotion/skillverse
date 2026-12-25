<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('distraction_triggers')) {
            return;
        }

        Schema::create('distraction_triggers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('trigger_name', 120);
            $table->string('trigger_type', 30)->default('other');
            $table->text('details')->nullable();
            $table->unsignedSmallInteger('occurrences')->default(1);
            $table->date('noticed_on')->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['user_id', 'noticed_on'], 'distraction_triggers_user_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distraction_triggers');
    }
};
