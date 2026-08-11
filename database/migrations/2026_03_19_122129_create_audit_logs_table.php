<?php
// database/migrations/2024_01_01_000025_create_audit_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('action'); // created, updated, deleted, approved, paid, rejected
            $table->string('model_type')->nullable(); // Employee, Payroll, Loan, Leave
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('description');
            $table->string('ip_address')->nullable();
            $table->timestamps();

            $table->index('account_id');
            $table->index('user_id');
            $table->index('model_type');
            $table->index('model_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
