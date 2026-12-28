<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('focus_zone_retention_governance_compliance_checks')) return;
        Schema::create('focus_zone_retention_governance_compliance_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('control_reference', 180)->nullable();
            $table->text('check_description')->nullable();
            $table->date('check_date')->nullable();
            $table->string('result', 180)->nullable();
            $table->text('remediation_notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at'], 'sv96_08_user_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('focus_zone_retention_governance_compliance_checks'); }
};
