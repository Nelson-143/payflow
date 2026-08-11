<?php
// database/migrations/2025_01_01_000001_create_salary_components_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            // Type: basic (only one), allowance (multiple), deduction, other
            $table->enum('component_type', ['basic', 'allowance', 'deduction', 'other'])->default('allowance');

            // Tax treatment
            $table->boolean('is_taxable')->default(true);

            // Is this component part of gross salary calculation?
            $table->boolean('is_part_of_gross')->default(true);

            // Is this mandatory for all employees?
            $table->boolean('is_mandatory')->default(false);

            // Display order
            $table->integer('sort_order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
            $table->index('component_type');
            $table->index('is_active');
            $table->unique(['account_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_components');
    }
};
