<?php
// app/Models/EmployeePayslip.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmployeePayslip extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_payroll_id',
        'employee_id',
        'payroll_run_id',
        'payslip_number',
        'template_id',
        'pdf_path',
        'is_sent',
        'sent_at',
        'viewed_at'
    ];

    protected $casts = [
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payslip) {
            if (empty($payslip->uuid)) {
                $payslip->uuid = (string) Str::uuid();
            }
            if (empty($payslip->payslip_number)) {
                $payslip->payslip_number = $payslip->generatePayslipNumber();
            }
        });
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employeePayroll()
    {
        return $this->belongsTo(EmployeePayroll::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payrollRun()
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function template()
    {
        return $this->belongsTo(PayslipTemplate::class, 'template_id');
    }

    public function generatePayslipNumber()
    {
        $suffix = $this->employee_payroll_id
            ? str_pad((string) $this->employee_payroll_id, 6, '0', STR_PAD_LEFT)
            : strtoupper(Str::random(8));

        return 'PSLIP-' . date('Ymd') . '-' . $suffix;
    }

    public function markAsSent()
    {
        $this->update(['is_sent' => true, 'sent_at' => now()]);
    }

    public function markAsViewed()
    {
        $this->update(['viewed_at' => now()]);
    }
}
