
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            // Event ownership and approval
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('event_type_id')
                ->constrained('event_types')
                ->restrictOnDelete();

            $table->foreignId('event_status_id')
                ->constrained('event_statuses')
                ->restrictOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Event information
            $table->string('title', 255);
            $table->text('description')->nullable();

            // Schedule
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');

            // Location
            $table->string('venue', 255)->nullable();

            // All-day event
            $table->boolean('is_all_day')->default(false);

            // Memorandum information
            $table->string('memorandum_reference', 100)->nullable();
            $table->string('memorandum_file_path')->nullable();

            // Approval timestamp
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // Useful calendar query indexes
            $table->index(['start_datetime', 'end_datetime']);
            $table->index('event_status_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
