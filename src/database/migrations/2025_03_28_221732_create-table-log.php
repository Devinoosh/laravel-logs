<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(config('logs.table_name', 'model_logs'), function (Blueprint $table) {
            $table->id();

            // Polymorphic relation (e.g., logable_type and logable_id)
            $table->morphs('logable');

            // Optional relation to the user who triggered the log
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete()
                ->comment('ID of the user who triggered the log');

            // Main log message
            $table->text('message')->comment('Main log message');

            // Type of log: info, warning, error, success, debug, etc.
            $table->string('type', 20)
                ->default('info')
                ->index()
                ->comment('Log type (info, warning, error, etc.)');

            // Optional tag for filtering logs
            $table->string('tag', 100)
                ->nullable()
                ->index()
                ->comment('Optional tag or category for the log');

            // Additional metadata (e.g., IP, request data, etc.)
            $table->json('meta')
                ->nullable()
                ->comment('Optional extra data in JSON format');

            // Timestamps (created_at & updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(config('logs.table_name', 'model_logs'));
    }
};
