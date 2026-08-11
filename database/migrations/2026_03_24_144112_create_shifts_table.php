<?php
// database/migrations/2025_01_01_000010_create_shifts_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            $table->time('start_time');
            $table->time('end_time');
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();

            $table->enum('shift_type', ['fixed', 'rotating', 'flexible'])->default('fixed');

            $table->json('overtime_rules')->nullable();
            $table->json('night_shift_differential')->nullable();

            $table->integer('grace_minutes_late')->default(15);
            $table->integer('grace_minutes_early_departure')->default(15);

            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
            $table->index('shift_type');
            $table->unique(['account_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
