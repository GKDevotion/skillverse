<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_privacy_impact_assessments')) {
            return;
        }

        Schema::create('focus_zone_retention_governance_privacy_impact_assessments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 180);
            $table->string('reference_code', 80)->nullable();
            $table->string('status', 24)->default('draft');
            $table->string('owner_name', 120)->nullable();
            $table->date('due_date')->nullable();
            $table->text('description')->nullable();
            $table->text('resolution')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index('user_id', 'sv335uid_idx');
            $table->index(['user_id', 'status'], 'sv335st_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('focus_zone_retention_governance_privacy_impact_assessments');
    }
};
