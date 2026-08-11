<?php
// database/migrations/2025_01_01_000021_add_circular_fks_to_attendance_and_overtime.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add FK: attendance_summary.overtime_request_id → overtime_requests.id
        Schema::table('attendance_summary', function (Blueprint $table) {
            $table->foreign('overtime_request_id')
                  ->references('id')
                  ->on('overtime_requests')
                  ->nullOnDelete()
                  ->name('attendance_summary_overtime_request_id_foreign');
        });

        // Add FK: overtime_requests.attendance_summary_id → attendance_summary.id
        Schema::table('overtime_requests', function (Blueprint $table) {
            $table->foreign('attendance_summary_id')
                  ->references('id')
                  ->on('attendance_summary')
                  ->nullOnDelete()
                  ->name('overtime_requests_attendance_summary_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_summary', function (Blueprint $table) {
            $table->dropForeign(['overtime_request_id']);
        });

        Schema::table('overtime_requests', function (Blueprint $table) {
            $table->dropForeign(['attendance_summary_id']);
        });
    }
};
