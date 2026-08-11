<?php
// database/migrations/2025_01_01_000015_create_holidays_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->date('holiday_date');
            $table->enum('holiday_type', ['public', 'company', 'religious'])->default('public');

            $table->enum('pay_type', ['normal_pay', 'double_pay', 'time_in_lieu'])->default('normal_pay');
            $table->boolean('is_working_day')->default(false);
            $table->boolean('is_recurring')->default(false);

            $table->enum('region', ['mainland', 'zanzibar', 'both'])->default('both');

            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();

            $table->timestamps();

            $table->index('account_id');
            $table->index('holiday_date');
            $table->index('holiday_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
