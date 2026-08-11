<?php
// app/Models/LeaveType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LeaveType extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'days_per_year',
        'carry_forward',
        'max_carry_forward',
        'requires_approval',
        'is_paid',
        'allow_encashment',
        'encashment_condition',
        'encashment_requires_approval',
        'max_encashable_days',
        'encashment_rate'
    ];

    protected $casts = [
        'days_per_year' => 'integer',
        'carry_forward' => 'boolean',
        'max_carry_forward' => 'integer',
        'requires_approval' => 'boolean',
        'is_paid' => 'boolean',
        'allow_encashment' => 'boolean',
        'encashment_requires_approval' => 'boolean',
        'max_encashable_days' => 'integer',
        'encashment_rate' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($leaveType) {
            if (empty($leaveType->uuid)) {
                $leaveType->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function encashmentRequests()
    {
        return $this->hasMany(LeaveEncashment::class);
    }

    // Helper methods
    public function canEncash($remainingDays)
    {
        if (!$this->allow_encashment) return false;

        if ($this->max_encashable_days && $remainingDays > $this->max_encashable_days) {
            return false;
        }

        return $remainingDays > 0;
    }

    public function calculateEncashmentAmount($days, $dailySalary)
    {
        $encashableDays = $days;
        if ($this->max_encashable_days && $encashableDays > $this->max_encashable_days) {
            $encashableDays = $this->max_encashable_days;
        }

        return ($dailySalary * $encashableDays) * ($this->encashment_rate / 100);
    }
}
