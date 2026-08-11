<?php
// app/Models/LeaveEncashment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeaveEncashment extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'leave_type_id',
        'days_encashed',
        'amount',
        'encashment_date',
        'encashment_reason',
        'remarks',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'payroll_id'
    ];

    protected $casts = [
        'days_encashed' => 'integer',
        'amount' => 'decimal:2',
        'encashment_date' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($encashment) {
            if (empty($encashment->uuid)) {
                $encashment->uuid = (string) Str::uuid();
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

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
}
