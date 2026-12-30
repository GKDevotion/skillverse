<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $tableName = 'learner_group_project_collaboration_effectiveness_assessments';
    private string $foreignKeyName = 'sv879_user_fk';

    public function up(): void
    {
        if (!Schema::hasTable($this->tableName)) {
            Schema::create($this->tableName, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title', 180);
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending');
                $table->unsignedTinyInteger('score')->nullable();
                $table->text('review_notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index('user_id', 'sv879_user_idx');
                $table->index('status', 'sv879_status_idx');
                $table->index('created_at', 'sv879_created_idx');
            });
        }

        if (Schema::hasTable($this->tableName)
            && Schema::hasColumn($this->tableName, 'user_id')
            && Schema::hasTable('users')) {
            $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $this->tableName)
                ->where('CONSTRAINT_NAME', $this->foreignKeyName)
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();

            if (!$exists) {
                Schema::table($this->tableName, function (Blueprint $table) {
                    $table->foreign('user_id', $this->foreignKeyName)
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists($this->tableName);
    }
};
