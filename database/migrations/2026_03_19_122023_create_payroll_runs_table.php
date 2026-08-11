<?php
// database/migrations/2025_04_10_000002_create_payroll_runs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            
            // Payroll identification
            $table->string('name')->nullable();
            $table->date('payroll_month');
            $table->date('payment_date');
            $table->enum('run_mode', ['manual', 'auto', 'hybrid'])->default('manual');
            $table->enum('status', ['draft', 'processing', 'ready', 'approved', 'paid', 'cancelled'])->default('draft');
            
            // Totals
            $table->decimal('total_gross', 15, 2)->default(0);
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('total_net', 15, 2)->default(0);
            $table->decimal('total_employer_cost', 15, 2)->default(0);
            $table->integer('employee_count')->default(0);
            
            // Audit
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('account_id');
            $table->index('payroll_month');
            $table->index('status');
            $table->unique(['account_id', 'payroll_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_runs');
    }
};