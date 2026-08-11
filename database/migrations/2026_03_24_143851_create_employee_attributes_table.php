<?php
// database/migrations/2025_01_01_000006_create_employee_attributes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->string('attribute_key');
            $table->json('attribute_value');

            $table->date('effective_from');
            $table->date('effective_to')->nullable();

            $table->timestamps();

            $table->index('employee_id');
            $table->index('attribute_key');
            $table->unique(['employee_id', 'attribute_key', 'effective_from'], 'emp_attr_effective_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_attributes');
    }
};
