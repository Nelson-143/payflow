<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'accounts_status_created_idx');
            $table->index(['region', 'status'], 'accounts_region_status_idx');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->index(['account_id', 'branch_id', 'status'], 'users_account_branch_status_idx');
            $table->index(['account_id', 'last_login'], 'users_account_login_idx');
        });
        Schema::table('branches', fn (Blueprint $table) => $table->index(['account_id', 'name'], 'branches_account_name_idx'));
        Schema::table('positions', fn (Blueprint $table) => $table->index(['account_id', 'title'], 'positions_account_title_idx'));
        Schema::table('attendances', fn (Blueprint $table) => $table->index(['account_id', 'date', 'employee_id'], 'attendances_account_date_employee_idx'));
        Schema::table('payroll_runs', fn (Blueprint $table) => $table->index(['account_id', 'payroll_month', 'period_start'], 'payroll_runs_account_period_idx'));
        Schema::table('employee_salary_structures', fn (Blueprint $table) => $table->index(['employee_id', 'is_active', 'effective_from', 'effective_to'], 'salary_structures_employee_effective_idx'));
        Schema::table('employee_payslips', function (Blueprint $table) {
            $table->index(['account_id', 'is_sent', 'created_at'], 'payslips_account_sent_created_idx');
            $table->index(['account_id', 'employee_id', 'created_at'], 'payslips_account_employee_created_idx');
        });
        Schema::table('biometric_devices', fn (Blueprint $table) => $table->index(['account_id', 'is_active', 'last_sync_at'], 'biometric_account_active_sync_idx'));
        Schema::table('attendance_sync_logs', function (Blueprint $table) {
            $table->index(['account_id', 'device_id', 'created_at'], 'sync_logs_account_device_created_idx');
            $table->index(['account_id', 'status', 'created_at'], 'sync_logs_account_status_created_idx');
        });
        Schema::table('audit_logs', fn (Blueprint $table) => $table->index(['account_id', 'created_at'], 'audit_logs_account_created_idx'));
        Schema::table('failed_login_attempts', function (Blueprint $table) {
            $table->index(['ip_address', 'created_at'], 'failed_logins_ip_created_idx');
            $table->index(['email', 'created_at'], 'failed_logins_email_created_idx');
        });
        Schema::table('account_subscriptions', fn (Blueprint $table) => $table->index(['status', 'ends_at', 'grace_ends_at'], 'account_subscriptions_expiry_idx'));
        Schema::table('subscription_payment_requests', function (Blueprint $table) {
            $table->index(['account_id', 'status', 'created_at'], 'subscription_payments_account_status_idx');
            $table->index(['status', 'created_at'], 'subscription_payments_review_idx');
        });
    }

    public function down(): void
    {
        $indexes = [
            'accounts'=>['accounts_status_created_idx','accounts_region_status_idx'],
            'users'=>['users_account_branch_status_idx','users_account_login_idx'],
            'branches'=>['branches_account_name_idx'],
            'positions'=>['positions_account_title_idx'], 'attendances'=>['attendances_account_date_employee_idx'],
            'payroll_runs'=>['payroll_runs_account_period_idx'],
            'employee_salary_structures'=>['salary_structures_employee_effective_idx'],
            'employee_payslips'=>['payslips_account_sent_created_idx','payslips_account_employee_created_idx'],
            'biometric_devices'=>['biometric_account_active_sync_idx'],
            'attendance_sync_logs'=>['sync_logs_account_device_created_idx','sync_logs_account_status_created_idx'],
            'audit_logs'=>['audit_logs_account_created_idx'],
            'failed_login_attempts'=>['failed_logins_ip_created_idx','failed_logins_email_created_idx'],
            'account_subscriptions'=>['account_subscriptions_expiry_idx'],
            'subscription_payment_requests'=>['subscription_payments_account_status_idx','subscription_payments_review_idx'],
        ];
        foreach ($indexes as $tableName => $names) {
            Schema::table($tableName, function (Blueprint $table) use ($names) {
                foreach ($names as $name) $table->dropIndex($name);
            });
        }
    }
};
