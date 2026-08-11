<?php
// database/migrations/2024_01_01_000005_create_employees_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();

            // Employee identification
            $table->string('employee_code');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('other_names')->nullable();

            // Personal details
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();

            // Employment details
            $table->date('hire_date');
            $table->date('termination_date')->nullable();
            $table->enum('employment_status', ['active', 'terminated', 'on_leave', 'suspended'])->default('active');

            // Identification numbers
            $table->string('national_id')->nullable();
            $table->string('tax_id')->nullable(); // TIN
            $table->string('passport_photo')->nullable();

            // Biometric integration
            $table->string('biometric_id')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('account_id');
            $table->index('branch_id');
            $table->index('department_id');
            $table->index('position_id');
            $table->index('employee_code');
            $table->index('biometric_id');
            $table->index('employment_status');
            $table->unique(['account_id', 'employee_code']);
            $table->unique(['account_id', 'biometric_id'])->whereNotNull('biometric_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
