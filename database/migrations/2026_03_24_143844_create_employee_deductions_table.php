<?php
// database/migrations/2025_01_01_000005_create_employee_deductions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('deduction_id')->constrained()->onDelete('cascade');

            $table->json('custom_calculation_config')->nullable();

            $table->decimal('total_amount', 12, 2)->nullable();
            $table->decimal('remaining_balance', 12, 2)->nullable();
            $table->decimal('paid_amount', 12, 2)->default(0);

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('employee_id');
            $table->index('deduction_id');
            $table->index('effective_from');
            $table->unique(['employee_id', 'deduction_id', 'effective_from'], 'emp_ded_effective_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_deductions');
    }
};
