<?php
// database/migrations/2025_01_01_000013_create_attendance_summary_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_summary', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->date('attendance_date');

            $table->foreignId('shift_id')->nullable()->constrained()->nullOnDelete();
            $table->string('shift_name')->nullable();

            $table->time('actual_check_in')->nullable();
            $table->time('actual_check_out')->nullable();
            $table->time('scheduled_start')->nullable();
            $table->time('scheduled_end')->nullable();

            $table->decimal('regular_hours', 5, 2)->default(0);
            $table->decimal('overtime_hours', 5, 2)->default(0);
            $table->integer('late_minutes')->default(0);
            $table->integer('early_departure_minutes')->default(0);

            $table->enum('attendance_status', ['present', 'absent', 'late', 'half_day', 'holiday', 'leave', 'weekend'])->default('present');
            $table->enum('overtime_status', ['none', 'approved', 'pending'])->default('none');

            $table->integer('total_break_minutes')->default(0);

            $table->foreignId('leave_application_id')->nullable()->constrained()->nullOnDelete();

            // ✅ FIXED: Changed from foreignId()->constrained() to unsignedBigInteger
            // The foreign key constraint will be added in a later migration after overtime_requests table exists
            $table->unsignedBigInteger('overtime_request_id')->nullable();

            $table->json('processed_from')->nullable();

            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('attendance_date');
            $table->index('attendance_status');
            $table->index('overtime_request_id'); // ✅ Added index for query performance
            $table->unique(['employee_id', 'attendance_date'], 'unique_daily_attendance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_summary');
    }
};
