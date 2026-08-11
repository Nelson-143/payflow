<?php
// app/Models/SalaryAdvance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SalaryAdvance extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'amount',
        'reason',
        'request_date',
        'approval_date',
        'disbursement_date',
        'status',
        'approved_by',
        'payroll_id'  // When this advance was deducted from payroll
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'request_date' => 'date',
        'approval_date' => 'date',
        'disbursement_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($advance) {
            if (empty($advance->uuid)) {
                $advance->uuid = (string) Str::uuid();
            }

            if (empty($advance->account_id) && $advance->employee) {
                $advance->account_id = $advance->employee->account_id;
            }

            if (empty($advance->request_date)) {
                $advance->request_date = Carbon::now();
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

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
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

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helper Methods
    public function approve($userId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approval_date' => Carbon::now()
        ]);
    }

    public function disburse()
    {
        $this->update([
            'status' => 'disbursed',
            'disbursement_date' => Carbon::now()
        ]);
    }

    public function markAsDeducted($payrollId)
    {
        $this->update([
            'status' => 'completed',
            'payroll_id' => $payrollId
        ]);
    }

    public function reject($userId, $reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'approved_by' => $userId,
            'rejection_reason' => $reason
        ]);
    }

    // Calculate maximum allowed advance (50% of basic salary by default, but configurable)
    public static function getMaxAdvanceAmount($employeeId)
    {
        $employee = Employee::find($employeeId);
        if (!$employee) return 0;

        // Get policy from settings or use default 50%
        $maxPercentage = 50; // This should come from company settings
        return ($employee->basic_salary * $maxPercentage) / 100;
    }
}
