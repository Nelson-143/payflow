<?php
// app/Models/AttendanceRule.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttendanceRule extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'description',
        'standard_hours_per_day',
        'working_days',
        'grace_rules',
        'penalty_deduction_id',
        'penalty_config',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'working_days' => 'array',
        'grace_rules' => 'array',
        'penalty_config' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($rule) {
            if (empty($rule->uuid)) {
                $rule->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function penaltyDeduction()
    {
        return $this->belongsTo(Deduction::class, 'penalty_deduction_id');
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
    public function calculateLatePenalty($lateMinutes)
    {
        if (!$this->penalty_config) {
            return 0;
        }

        $config = $this->penalty_config;

        if ($config['type'] === 'per_minute') {
            return $lateMinutes * $config['value'];
        }

        if ($config['type'] === 'fixed') {
            return $config['value'];
        }

        return 0;
    }
}
