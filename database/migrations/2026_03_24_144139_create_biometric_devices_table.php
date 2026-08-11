<?php
// database/migrations/2025_01_01_000016_create_biometric_devices_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biometric_devices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');

            $table->string('device_name');
            $table->enum('device_type', ['ZKTECO', 'MATRIX', 'other'])->default('ZKTECO');

            $table->string('ip_address', 45);
            $table->integer('port')->default(4370);
            $table->string('db_type')->default('postgresql');
            $table->string('db_host')->nullable();
            $table->integer('db_port')->nullable();
            $table->string('db_name')->nullable();
            $table->string('db_user')->nullable();
            $table->text('db_password')->nullable(); // Changed from string to text
            $table->string('db_table_prefix')->nullable();
            $table->text('api_key')->nullable(); // Changed from string to text (40 was too short)
            $table->string('serial_number')->nullable();

            $table->enum('sync_frequency', ['realtime', 'hourly', 'daily', 'manual'])->default('manual');
            $table->timestamp('last_sync_at')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('account_id');
            $table->index('device_type');
            $table->index('api_key'); // Added index for API key lookups
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biometric_devices');
    }
};
