
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Task relationships
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('priority_id')
                ->constrained('task_priorities')
                ->restrictOnDelete();

            $table->foreignId('status_id')
                ->constrained('task_statuses')
                ->restrictOnDelete();

            // Task information
            $table->string('task_title', 255);
            $table->text('description')->nullable();

            // Task schedule
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            // Completion information
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
