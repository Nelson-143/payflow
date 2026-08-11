<?php
// app/Models/PayrollRun.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PayrollRun extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $with = [
        'processor',
        'approver',
    ];

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'payroll_month',
        'period_start',
        'period_end',
        'payment_date',
        'run_mode',
        'payroll_type',
        'status',
        'total_gross',
        'total_deductions',
        'total_net',
        'total_employer_cost',
        'employee_count',
        'processed_by',
        'approved_by',
        'approved_at',
        'paid_at',
        'notes',
        'payroll_reason'
    ];

    protected $casts = [
        'payroll_month' => 'date',
        'period_start' => 'date',
        'period_end' => 'date',
        'payment_date' => 'date',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
        'total_gross' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net' => 'decimal:2',
        'total_employer_cost' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payroll) {
            if (empty($payroll->uuid)) {
                $payroll->uuid = (string) Str::uuid();
            }
            if (empty($payroll->name)) {
                $payrollMonth = Carbon::parse($payroll->payroll_month);
                $periodStart = $payroll->period_start ? Carbon::parse($payroll->period_start) : $payrollMonth->copy()->startOfMonth();
                $periodEnd = $payroll->period_end ? Carbon::parse($payroll->period_end) : $payrollMonth->copy()->endOfMonth();
                $monthLabel = $payrollMonth->format('F Y');

                $payroll->name = $periodStart->isSameDay($payrollMonth->copy()->startOfMonth())
                    && $periodEnd->isSameDay($payrollMonth->copy()->endOfMonth())
                        ? "Payroll - {$monthLabel}"
                        : "Payroll - {$monthLabel} ({$periodStart->format('d M')} - {$periodEnd->format('d M Y')})";
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employeePayrolls()
    {
        return $this->hasMany(EmployeePayroll::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'ready');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    // Helper Methods
    public function approve($userId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => now()
        ]);
    }

    public function markAsPaid()
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
        
        // Mark all employee payrolls as paid
        $this->employeePayrolls()->update(['payment_status' => 'paid']);
    }

    public function calculateTotals()
    {
        $this->update([
            'total_gross' => $this->employeePayrolls()->sum('gross_salary'),
            'total_deductions' => $this->employeePayrolls()->sum('total_deductions'),
            'total_net' => $this->employeePayrolls()->sum('net_pay'),
            'total_employer_cost' => $this->employeePayrolls()->sum('total_employer_cost'),
            'employee_count' => $this->employeePayrolls()->count()
        ]);
    }
}
