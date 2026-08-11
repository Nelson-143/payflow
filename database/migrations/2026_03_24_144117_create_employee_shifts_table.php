<?php
// database/migrations/2025_01_01_000011_create_employee_shifts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('shift_id')->constrained()->onDelete('cascade');

            $table->date('effective_from');
            $table->date('effective_to')->nullable();

            $table->json('rotation_pattern')->nullable();
            $table->date('rotation_start_date')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('employee_id');
            $table->index('shift_id');
            $table->index(['effective_from', 'effective_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_shifts');
    }
};
