<?php
// database/migrations/xxxx_xx_xx_create_attendance_sync_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceSyncLogsTable extends Migration
{
    public function up()
    {
        Schema::create('attendance_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('device_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('sync_id');
            $table->dateTime('check_in');
            $table->dateTime('check_out');
            $table->json('raw_data')->nullable();
            $table->string('status')->default('synced');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->foreign('account_id')->references('id')->on('accounts');
            $table->foreign('device_id')->references('id')->on('biometric_devices');
            $table->foreign('employee_id')->references('id')->on('employees');

            $table->index(['account_id', 'device_id', 'employee_id']);
            $table->index(['sync_id']);
            $table->index(['check_in', 'check_out']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendance_sync_logs');
    }
}
