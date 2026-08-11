<?php
// database/migrations/2025_04_10_000003_create_employee_payrolls_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_payrolls', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('payroll_run_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            
            // Salary components (snapshot)
            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('total_allowances', 12, 2)->default(0);
            $table->decimal('overtime_amount', 12, 2)->default(0);
            $table->decimal('bonus_amount', 12, 2)->default(0);
            $table->decimal('gross_salary', 12, 2)->default(0);
            
            // Deductions
            $table->json('deduction_breakdown')->nullable();
            $table->decimal('total_deductions', 12, 2)->default(0);
            $table->decimal('paye_amount', 12, 2)->default(0);
            $table->decimal('nssf_amount', 12, 2)->default(0);
            $table->decimal('loan_deductions', 12, 2)->default(0);
            $table->decimal('advance_deductions', 12, 2)->default(0);
            
            // Net pay
            $table->decimal('net_pay', 12, 2)->default(0);
            
            // Employer contributions (snapshot)
            $table->json('employer_contributions')->nullable();
            $table->decimal('total_employer_cost', 12, 2)->default(0);
            
            // Attendance summary for the period
            $table->json('attendance_summary')->nullable();
            
            // Pro-rata data
            $table->boolean('is_pro_rata')->default(false);
            $table->integer('days_worked')->nullable();
            $table->integer('unpaid_leave_days')->default(0);
            
            // Adjustments
            $table->json('manual_adjustments')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            $table->index('payroll_run_id');
            $table->index('employee_id');
            $table->unique(['payroll_run_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_payrolls');
    }
};