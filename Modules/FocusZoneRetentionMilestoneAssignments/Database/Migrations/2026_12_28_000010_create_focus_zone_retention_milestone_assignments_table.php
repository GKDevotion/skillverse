<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('focus_zone_retention_milestone_assignments')) {
            Schema::create('focus_zone_retention_milestone_assignments', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('milestone_id');
                $table->string('assignee_name', 150);
$table->string('assignee_role', 120)->nullable();
$table->text('responsibility');
$table->date('due_on')->nullable();
$table->string('status', 24)->default('assigned');
                $table->timestamps();
            });
        }
        $indexes = collect(Schema::getIndexes('focus_zone_retention_milestone_assignments'))->pluck('name')->all();
        foreach ([
            'user_id' => 'fz_mil_user_idx',
            'milestone_id' => 'fz_mil_ref_idx',
        ] as $column => $name) {
            if (!in_array($name, $indexes, true)) {
                Schema::table('focus_zone_retention_milestone_assignments', function (Blueprint $blueprint) use ($column, $name) {
                    $blueprint->index($column, $name);
                });
            }
        }
    }
    public function down(): void {
        Schema::dropIfExists('focus_zone_retention_milestone_assignments');
    }
};
