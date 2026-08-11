<?php
// database/migrations/2024_01_01_000001_create_accounts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('accounts')) {
            Schema::create('accounts', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('name');
                $table->string('registration_number')->nullable();
                $table->string('tax_id')->nullable();
                $table->text('address')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('logo')->nullable();
                $table->enum('status', ['active', 'suspended', 'trial'])->default('active');
                $table->string('subscription_plan')->default('premium');
                $table->enum('region', ['mainland', 'zanzibar'])->default('mainland');
                $table->boolean('portal_enabled')->default(false);
                $table->timestamp('portal_enabled_at')->nullable();
                $table->foreignId('portal_enabled_by')->nullable();
                $table->json('settings')->nullable();
                $table->boolean('shifts_enabled')->default(false);
                $table->enum('payroll_mode', ['manual', 'auto', 'hybrid'])->default('manual');
                $table->integer('auto_payroll_day')->default(25);
                $table->integer('payroll_review_deadline_days')->default(3);
                $table->boolean('auto_approve_payroll')->default(false);
                $table->time('auto_payroll_time')->default('00:00');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
