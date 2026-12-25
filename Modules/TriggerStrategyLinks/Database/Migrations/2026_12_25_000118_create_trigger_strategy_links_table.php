<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('trigger_strategy_links')) {
            return;
        }

        Schema::create('trigger_strategy_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('distraction_trigger_id')->index();
            $table->unsignedBigInteger('distraction_strategy_id')->index();
            $table->string('personal_note', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(
                ['user_id', 'distraction_trigger_id', 'distraction_strategy_id'],
                'trigger_strategy_user_pair_uq'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trigger_strategy_links');
    }
};
