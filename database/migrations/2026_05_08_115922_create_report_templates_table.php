<?php
// database/migrations/2025_05_08_000001_create_report_templates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Report Templates (Saved reports)
        Schema::create('report_templates', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('category'); // employee, payroll, attendance, leave, loan, financial
            $table->string('type'); // list, summary, chart, custom
            $table->json('config')->nullable();
            $table->json('filters')->nullable();
            $table->json('columns')->nullable();
            $table->json('sorting')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->boolean('is_scheduled')->default(false);
            $table->string('schedule_cron')->nullable();
            $table->timestamps();

            $table->index('account_id');
            $table->index('category');
            $table->index('is_favorite');
        });

        // Saved Reports History
        Schema::create('report_history', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('report_template_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type');
            $table->json('parameters')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_size')->nullable();
            $table->integer('record_count')->default(0);
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();

            $table->index('account_id');
            $table->index('user_id');
            $table->index('generated_at');
        });

        // Report Schedules
        Schema::create('report_schedules', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('report_template_id')->constrained()->onDelete('cascade');
            $table->string('cron_expression');
            $table->json('recipients'); // email addresses
            $table->enum('format', ['pdf', 'excel', 'csv'])->default('pdf');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamp('next_run_at')->nullable();
            $table->timestamps();

            $table->index('account_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_schedules');
        Schema::dropIfExists('report_history');
        Schema::dropIfExists('report_templates');
    }
};
