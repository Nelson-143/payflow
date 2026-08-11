<?php
// database/migrations/2024_01_01_000008_create_employee_addresses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['residential', 'postal', 'emergency']);
            $table->text('address');
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('country')->default('Tanzania');
            $table->timestamps();

            $table->index('employee_id');

                });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_addresses');
    }
};
