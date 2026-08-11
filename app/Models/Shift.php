<?php
// app/Models/Shift.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Shift extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'start_time',
        'end_time',
        'break_start',
        'break_end',
        'shift_type',
        'overtime_rules',
        'night_shift_differential',
        'grace_minutes_late',
        'grace_minutes_early_departure',
        'is_default',
        'is_active'
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'break_start' => 'datetime:H:i',
        'break_end' => 'datetime:H:i',
        'overtime_rules' => 'array',
        'night_shift_differential' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($shift) {
            if (empty($shift->uuid)) {
                $shift->uuid = (string) Str::uuid();
            }

            // Ensure only one default shift per account
            if ($shift->is_default) {
                static::where('account_id', $shift->account_id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }
        });

        static::updating(function ($shift) {
            if ($shift->is_default) {
                static::where('account_id', $shift->account_id)
                    ->where('id', '!=', $shift->id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employeeShifts()
    {
        return $this->hasMany(EmployeeShift::class);
    }

    // Scopes
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFixed($query)
    {
        return $query->where('shift_type', 'fixed');
    }

    public function scopeRotating($query)
    {
        return $query->where('shift_type', 'rotating');
    }

    // Helper Methods
    public function getDurationAttribute()
    {
        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);

        if ($end->lessThan($start)) {
            $end->addDay();
        }

        return $end->diffInMinutes($start) / 60;
    }

    public function getBreakDurationAttribute()
    {
        if (!$this->break_start || !$this->break_end) {
            return 0;
        }

        $breakStart = Carbon::parse($this->break_start);
        $breakEnd = Carbon::parse($this->break_end);

        return $breakEnd->diffInMinutes($breakStart) / 60;
    }

    public function calculateOvertime($actualHours)
    {
        $config = $this->overtime_rules;
        $regularHours = $config['regular_hours'] ?? $this->duration;

        if ($actualHours <= $regularHours) {
            return 0;
        }

        $overtimeHours = $actualHours - $regularHours;
        $multiplier = $config['multiplier'] ?? 1.5;

        return $overtimeHours * $multiplier;
    }

    public function getNightShiftMultiplier($time)
    {
        if (!$this->night_shift_differential || !$this->night_shift_differential['enabled']) {
            return 1;
        }

        $nightStart = Carbon::parse($this->night_shift_differential['start_time']);
        $nightEnd = Carbon::parse($this->night_shift_differential['end_time']);
        $punchTime = Carbon::parse($time);

        if ($nightEnd->lessThan($nightStart)) {
            $nightEnd->addDay();
        }

        if ($punchTime->between($nightStart, $nightEnd)) {
            return $this->night_shift_differential['multiplier'] ?? 1.2;
        }

        return 1;
    }
}
