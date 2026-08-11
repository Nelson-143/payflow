<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('shift_id')->nullable()->after('employee_id')->constrained()->nullOnDelete();
            $table->string('shift_name')->nullable()->after('shift_id');
            $table->time('scheduled_start')->nullable()->after('check_out');
            $table->time('scheduled_end')->nullable()->after('scheduled_start');
            $table->integer('late_minutes')->default(0)->after('overtime_hours');
            $table->boolean('grace_period_applied')->default(false)->after('late_minutes');

            $table->index(['account_id', 'shift_id'], 'attendances_account_shift_idx');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_account_shift_idx');
            $table->dropConstrainedForeignId('shift_id');
            $table->dropColumn([
                'shift_name',
                'scheduled_start',
                'scheduled_end',
                'late_minutes',
                'grace_period_applied',
            ]);
        });
    }
};
