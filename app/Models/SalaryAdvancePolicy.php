<?php
// app/Models/SalaryAdvancePolicy.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SalaryAdvancePolicy extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'description',
        'limits_config',
        'repayment_config',
        'approval_config',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'limits_config' => 'array',
        'repayment_config' => 'array',
        'approval_config' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($policy) {
            if (empty($policy->uuid)) {
                $policy->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?? now()->toDateString();

        return $query->where('is_active', true)
            ->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->where('effective_to', '>=', $date)
                  ->orWhereNull('effective_to');
            });
    }

    // Helper Methods
    public function getMaxAdvanceAmount($basicSalary)
    {
        $config = $this->limits_config;
        $maxPercentage = $config['max_percentage'] ?? 50;

        return $basicSalary * ($maxPercentage / 100);
    }

    public function getDefaultRepaymentMonths()
    {
        $config = $this->repayment_config;
        return $config['deduction_months']['default'] ?? 1;
    }

    public function requiresApproval()
    {
        $config = $this->approval_config;
        return $config['requires_approval'] ?? true;
    }
}
