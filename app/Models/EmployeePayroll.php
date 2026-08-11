<?php
// app/Models/EmployeePayroll.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmployeePayroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'payroll_run_id',
        'employee_id',
        'basic_salary',
        'total_allowances',
        'overtime_amount',
        'bonus_amount',
        'gross_salary',
        'deduction_breakdown',
        'total_deductions',
        'paye_amount',
        'nssf_amount',
        'loan_deductions',
        'advance_deductions',
        'net_pay',
        'employer_contributions',
        'total_employer_cost',
        'attendance_summary',
        'is_pro_rata',
        'days_worked',
        'unpaid_leave_days',
        'manual_adjustments',
        'notes'
    ];

    protected $casts = [
        'deduction_breakdown' => 'array',
        'employer_contributions' => 'array',
        'attendance_summary' => 'array',
        'manual_adjustments' => 'array',
        'is_pro_rata' => 'boolean',
        'basic_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'paye_amount' => 'decimal:2',
        'nssf_amount' => 'decimal:2',
        'loan_deductions' => 'decimal:2',
        'advance_deductions' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'total_employer_cost' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employeePayroll) {
            if (empty($employeePayroll->uuid)) {
                $employeePayroll->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Helper Methods
    public function getDeductionBreakdownAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    public function getEmployerContributionsAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
}