<?php
// database/migrations/2025_01_01_000004_create_contributions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            // Category: statutory, pension, health, other
            $table->enum('category', ['statutory', 'pension', 'health', 'other'])->default('other');

            // Calculation configuration
            $table->json('calculation_config')->nullable();
            // Example: {"type": "percentage", "base": "gross_salary", "value": 10}
            // Example: {"type": "percentage", "base": "basic_salary", "value": 10, "cap": 4000000}

            $table->json('depends_on')->nullable();
            $table->json('applicability')->nullable();
            $table->json('remittance_details')->nullable();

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
        Schema::dropIfExists('contributions');
    }
};
