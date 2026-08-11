<?php
// database/migrations/2025_01_01_000014_create_overtime_requests_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            // ✅ FIXED: Remove constrained() - add FK later via separate migration
            $table->unsignedBigInteger('attendance_summary_id')->nullable();

            $table->date('overtime_date');
            $table->decimal('hours', 5, 2);
            $table->decimal('multiplier', 3, 2)->default(1.5);
            $table->text('reason')->nullable();

            $table->enum('source', ['auto_calculated', 'manual_request'])->default('auto_calculated');

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('status');
            $table->index('overtime_date');
            $table->index('attendance_summary_id'); // Add index for performance
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_requests');
    }
};
