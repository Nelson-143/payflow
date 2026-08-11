<?php
// database/migrations/2025_01_01_000007_create_loan_types_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // Terms configuration
            $table->json('terms_config')->nullable();
            // Example: {"max_amount_percentage_of_basic": 300, "interest_rate_default": 10, "min_interest": 0, "max_interest": 30}

            // Which deduction handles this loan?
            $table->foreignId('deduction_id')->constrained('deductions')->onDelete('cascade');

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
            $table->index('deduction_id');
            $table->unique(['account_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_types');
    }
};
