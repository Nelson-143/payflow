<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->string('payroll_type', 30)->default('regular')->after('run_mode');
            $table->text('payroll_reason')->nullable()->after('notes');
            $table->index(['account_id', 'payroll_type', 'payroll_month'], 'payroll_runs_account_type_month_idx');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropIndex('payroll_runs_account_type_month_idx');
            $table->dropColumn(['payroll_type', 'payroll_reason']);
        });
    }
};
