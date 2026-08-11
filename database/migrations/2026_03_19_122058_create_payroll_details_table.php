<?php
// database/migrations/2024_01_01_000023_create_payroll_details_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payroll_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_payroll_id')->constrained()->onDelete('cascade');
            $table->foreignId('salary_component_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['earnings', 'deductions']);
            $table->timestamps();

            $table->index('employee_payroll_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_details');
    }
};
