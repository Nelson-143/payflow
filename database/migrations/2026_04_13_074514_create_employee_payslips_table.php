<?php
// database/migrations/2024_XX_XX_XXXXXX_create_employee_payslips_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_payslips', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_payroll_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('payroll_run_id')->constrained()->onDelete('cascade');

            $table->string('payslip_number')->unique();
            $table->foreignId('template_id')->nullable()->constrained('payslip_templates')->nullOnDelete();
            $table->string('pdf_path')->nullable();

            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['account_id', 'employee_id']);
            $table->index('employee_payroll_id');
            $table->index('payroll_run_id');
            $table->index('payslip_number');
            $table->index('is_sent');
            $table->index('sent_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_payslips');
    }
};
