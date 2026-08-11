<?php
// app/Models/Payroll.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payroll extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'branch_id',
        'payroll_month',
        'payment_date',
        'processed_by',
        'approved_by',
        'total_gross',
        'total_deductions',
        'total_net',
        'total_employees',
        'status',
        'notes'
    ];

    protected $casts = [
        'payroll_month' => 'date',
        'payment_date' => 'date',
        'total_gross' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'total_net' => 'decimal:2',
        'total_employees' => 'integer',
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
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function employeePayrolls()
    {
        return $this->hasMany(EmployeePayroll::class);
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeForMonth($query, $month)
    {
        return $query->whereYear('payroll_month', $month->year)
                     ->whereMonth('payroll_month', $month->month);
    }

    // Methods
    public function calculateTotals()
    {
        $this->total_gross = $this->employeePayrolls()->sum('total_earnings');
        $this->total_deductions = $this->employeePayrolls()->sum('total_deductions');
        $this->total_net = $this->employeePayrolls()->sum('net_pay');
        $this->total_employees = $this->employeePayrolls()->count();
        $this->save();
    }

    public function approve($userId)
    {
        $this->status = 'approved';
        $this->approved_by = $userId;
        $this->save();
    }

    public function markAsPaid()
    {
        $this->status = 'paid';
        $this->save();

        foreach ($this->employeePayrolls as $employeePayroll) {
            $employeePayroll->payment_status = 'paid';
            $employeePayroll->payment_date = now();
            $employeePayroll->save();
        }
    }
}
