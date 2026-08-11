<?php
// database/migrations/2025_01_01_000009_create_salary_advances_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_advances', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->decimal('amount', 12, 2);
            $table->decimal('monthly_deduction', 12, 2);
            $table->integer('deduction_months');
            $table->integer('months_paid')->default(0);
            $table->decimal('remaining_balance', 12, 2);

            $table->text('reason')->nullable();
            $table->date('request_date');
            $table->date('approval_date')->nullable();
            $table->date('disbursement_date')->nullable();

            $table->enum('status', ['pending', 'approved', 'disbursed', 'completed', 'cancelled'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_advances');
    }
};
