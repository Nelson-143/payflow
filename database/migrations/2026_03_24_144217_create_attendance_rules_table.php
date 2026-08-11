<?php
// database/migrations/2025_01_01_000019_create_attendance_rules_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->text('description')->nullable();

            $table->decimal('standard_hours_per_day', 5, 2)->default(8);
            $table->json('working_days')->default('["monday","tuesday","wednesday","thursday","friday"]');

            $table->json('grace_rules')->nullable();

            $table->foreignId('penalty_deduction_id')->nullable()->constrained('deductions')->nullOnDelete();
            $table->json('penalty_config')->nullable();

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');
    }
};
