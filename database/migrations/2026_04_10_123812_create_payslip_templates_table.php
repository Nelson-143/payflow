<?php
// database/migrations/2025_04_10_000005_create_payslip_templates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payslip_templates', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->enum('template_type', ['standard', 'compact', 'detailed', 'custom'])->default('standard');
            
            // Template settings
            $table->json('header_settings')->nullable();
            $table->json('fields_config')->nullable(); // Which fields to show
            $table->json('layout_settings')->nullable();
            $table->json('color_settings')->nullable();
            $table->json('font_settings')->nullable();
            
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            $table->index('account_id');
            $table->index('is_default');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payslip_templates');
    }
};