<?php
// database/migrations/2025_01_01_000008_create_loans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('loan_type_id')->constrained()->onDelete('cascade');

            $table->decimal('amount', 12, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('total_repayable', 12, 2);
            $table->decimal('monthly_installment', 12, 2);
            $table->integer('repayment_period');
            $table->integer('months_paid')->default(0);
            $table->decimal('remaining_balance', 12, 2);

            $table->text('purpose')->nullable();
            $table->date('application_date');
            $table->date('approval_date')->nullable();
            $table->date('disbursement_date')->nullable();

            $table->enum('status', ['pending', 'approved', 'disbursed', 'completed', 'defaulted'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index('account_id');
            $table->index('employee_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
