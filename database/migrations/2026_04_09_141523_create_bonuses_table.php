<?php
// database/migrations/2025_04_10_000004_create_bonuses_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            
            $table->enum('bonus_type', ['performance', 'festival', 'one_time', 'commission', 'other'])->default('one_time');
            $table->decimal('amount', 12, 2);
            $table->text('reason')->nullable();
            $table->foreignId('payroll_run_id')->nullable()->constrained()->nullOnDelete();
            
            $table->timestamps();
            
            $table->index('account_id');
            $table->index('employee_id');
            $table->index('payroll_run_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses');
    }
};