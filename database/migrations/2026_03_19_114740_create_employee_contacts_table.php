<?php
// database/migrations/2024_01_01_000007_create_employee_contacts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['phone', 'email', 'emergency']);
            $table->string('value');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index('employee_id');
            $table->index('type');
            //$table->index('account_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_contacts');
    }
};
