<?php
// database/migrations/2025_01_01_000003_create_deductions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deductions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            $table->enum('category', ['statutory', 'voluntary', 'loan', 'advance', 'penalty', 'other'])->default('other');

            // Calculation configuration as JSON
            $table->json('calculation_config')->nullable();
            // Example: {"type": "percentage", "base": "gross_salary", "value": 10}
            // Example: {"type": "percentage", "base": "basic_salary", "value": 10, "cap": 4000000}
            // Example: {"type": "fixed", "value": 50000}
            // Example: {"type": "progressive", "brackets": [[0,270000,0], [270001,520000,9], ...]}

            // Which items must be calculated before this
            $table->json('depends_on')->nullable();

            // When does this apply?
            $table->json('applicability')->nullable();
            // Example: {"type": "all_employees"}
            // Example: {"type": "condition", "field": "has_heslb_loan", "operator": "=", "value": true}

            $table->boolean('reduces_taxable_income')->default(false);

            // Where does this money go?
            $table->json('remittance_details')->nullable();
            // Example: {"entity": "TRA", "account": "12345", "reference": "employer_tin"}

            $table->integer('priority_order')->default(100);

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
            $table->index('category');
            $table->index('priority_order');
            $table->index('is_active');
            $table->unique(['account_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deductions');
    }
};
