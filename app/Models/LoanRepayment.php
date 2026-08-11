<?php
// app/Models/LoanRepayment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'employee_payroll_id',
        'due_date',
        'amount',
        'paid_amount',
        'balance_after',
        'status'
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function employeePayroll()
    {
        return $this->belongsTo(EmployeePayroll::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeMissed($query)
    {
        return $query->where('status', 'missed');
    }

    public function scopeDueToday($query)
    {
        return $query->whereDate('due_date', now()->toDateString());
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                     ->where('status', 'pending');
    }

    // Methods
    public function markAsPaid($employeePayrollId)
    {
        $this->status = 'paid';
        $this->paid_amount = $this->amount;
        $this->employee_payroll_id = $employeePayrollId;
        $this->save();

        // Update loan status if all repayments are paid
        $this->loan->refresh();
        if ($this->loan->repayments()->where('status', '!=', 'paid')->count() == 0) {
            $this->loan->status = 'completed';
            $this->loan->save();
        }
    }
}
