<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['account_id', 'status'], 'users_account_status_idx');
            $table->index(['account_id', 'created_at'], 'users_account_created_idx');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->index(['account_id', 'employment_status', 'first_name'], 'employees_account_status_name_idx');
            $table->index(['account_id', 'branch_id', 'employment_status'], 'employees_account_branch_status_idx');
            $table->index(['account_id', 'department_id', 'employment_status'], 'employees_account_department_status_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['account_id', 'date', 'status'], 'attendances_account_date_status_idx');
            $table->index(['account_id', 'employee_id', 'date'], 'attendances_account_employee_date_idx');
        });

        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->index(['account_id', 'status', 'payroll_month'], 'payroll_runs_account_status_month_idx');
        });

        Schema::table('employee_payrolls', function (Blueprint $table) {
            $table->index(['payroll_run_id', 'net_pay'], 'employee_payrolls_run_net_idx');
            $table->index(['employee_id', 'payroll_run_id'], 'employee_payrolls_employee_run_idx');
        });

        Schema::table('leave_applications', function (Blueprint $table) {
            $table->index(['account_id', 'status', 'start_date'], 'leave_apps_account_status_start_idx');
            $table->index(['account_id', 'employee_id', 'status'], 'leave_apps_account_employee_status_idx');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->index(['account_id', 'status', 'employee_id'], 'loans_account_status_employee_idx');
        });

        Schema::table('salary_advances', function (Blueprint $table) {
            $table->index(['account_id', 'status', 'employee_id'], 'salary_advances_account_status_employee_idx');
        });
    }

    public function down(): void
    {
        Schema::table('salary_advances', function (Blueprint $table) {
            $table->dropIndex('salary_advances_account_status_employee_idx');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex('loans_account_status_employee_idx');
        });

        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropIndex('leave_apps_account_status_start_idx');
            $table->dropIndex('leave_apps_account_employee_status_idx');
        });

        Schema::table('employee_payrolls', function (Blueprint $table) {
            $table->dropIndex('employee_payrolls_run_net_idx');
            $table->dropIndex('employee_payrolls_employee_run_idx');
        });

        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropIndex('payroll_runs_account_status_month_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_account_date_status_idx');
            $table->dropIndex('attendances_account_employee_date_idx');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_account_status_name_idx');
            $table->dropIndex('employees_account_branch_status_idx');
            $table->dropIndex('employees_account_department_status_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_account_status_idx');
            $table->dropIndex('users_account_created_idx');
        });
    }
};
