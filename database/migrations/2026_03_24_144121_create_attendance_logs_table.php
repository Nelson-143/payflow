<?php
// database/migrations/2025_01_01_000012_create_attendance_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->string('biometric_id')->nullable();
            $table->date('log_date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->time('break_in')->nullable();
            $table->time('break_out')->nullable();

            $table->enum('source', ['biometric', 'manual', 'api', 'import'])->default('manual');
            $table->json('raw_data')->nullable();

            $table->string('device_id')->nullable();
            $table->string('device_name')->nullable();

            $table->boolean('is_processed')->default(false);
            $table->timestamp('processed_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('log_date');
            $table->index('source');
            $table->index('is_processed');
            $table->unique(['employee_id', 'log_date', 'check_in'], 'unique_attendance_log');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
