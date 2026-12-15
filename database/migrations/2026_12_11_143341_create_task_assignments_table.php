<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();

            // Task and assigned employee
            $table->foreignId('task_id')
                ->constrained('tasks')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Assignment information
            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assignment_status_id')
                ->constrained('task_assignment_statuses')
                ->restrictOnDelete();

            $table->timestamp('assigned_at');

            $table->timestamps();

            // Prevent assigning the same employee twice to one task
            $table->unique(['task_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_assignments');
    }
};
