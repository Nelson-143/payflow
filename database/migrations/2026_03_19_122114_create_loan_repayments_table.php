<?php
// database/migrations/2024_01_01_000024_create_loan_repayments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_payroll_id')->nullable()->constrained()->nullOnDelete();
            $table->date('due_date');
            $table->decimal('amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance_after', 10, 2);
            $table->enum('status', ['pending', 'paid', 'missed'])->default('pending');
            $table->timestamps();

            $table->index('loan_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_repayments');
    }
};
