<?php
// app/Models/Loan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Loan extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'loan_type_id',
        'amount',
        'interest_rate',
        'total_repayable',
        'monthly_installment',
        'repayment_period',
        'months_paid',
        'remaining_balance',
        'purpose',
        'application_date',
        'approval_date',
        'disbursement_date',
        'status',
        'approved_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'total_repayable' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'application_date' => 'date',
        'approval_date' => 'date',
        'disbursement_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            if (empty($loan->uuid)) {
                $loan->uuid = (string) Str::uuid();
            }

            if (empty($loan->account_id) && $loan->employee) {
                $loan->account_id = $loan->employee->account_id;
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function loanType()
    {
        return $this->belongsTo(LoanType::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeDisbursed($query)
    {
        return $query->where('status', 'disbursed');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['approved', 'disbursed']);
    }

    // Helper Methods
    public function markAsApproved($userId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approval_date' => now()
        ]);
    }

    public function markAsDisbursed()
    {
        $this->update([
            'status' => 'disbursed',
            'disbursement_date' => now()
        ]);
    }

    public function updateBalance($paidAmount)
    {
        $this->remaining_balance -= $paidAmount;
        $this->months_paid++;

        if ($this->remaining_balance <= 0) {
            $this->status = 'completed';
        }

        $this->save();
    }
}
