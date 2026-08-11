<?php
// app/Models/OvertimeRule.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OvertimeRule extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'applies_when',
        'calculation_config',
        'source_config',
        'limits',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'applies_when' => 'array',
        'calculation_config' => 'array',
        'source_config' => 'array',
        'limits' => 'array',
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
    public function appliesOn($date)
    {
        $config = $this->applies_when;
        $isWeekend = in_array($date->dayOfWeek, [6, 0]);

        if (isset($config['is_holiday'])) {
            return Holiday::where('holiday_date', $date)->exists();
        }

        if (isset($config['days'])) {
            if (in_array('weekend', $config['days'])) {
                return $isWeekend;
            }
            if (in_array('weekday', $config['days'])) {
                return !$isWeekend;
            }
        }

        return true;
    }

    public function calculate($hours, $hourlyRate)
    {
        $config = $this->calculation_config;

        if ($config['type'] === 'multiplier') {
            return $hours * $hourlyRate * $config['multiplier'];
        }

        if ($config['type'] === 'fixed') {
            return $hours * $config['amount'];
        }

        return 0;
    }
}
