<?php
// database/migrations/2025_01_01_000002_create_employee_salary_structures_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_salary_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('salary_component_id')->constrained()->onDelete('cascade');

            $table->decimal('custom_value', 12, 2)->nullable();

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('employee_id');
            $table->index('salary_component_id');
            $table->index('effective_from');
            $table->index('is_active');
            $table->unique(['employee_id', 'salary_component_id', 'effective_from'], 'emp_comp_effective_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_salary_structures');
    }
};
