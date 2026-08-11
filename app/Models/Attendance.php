<?php
// app/Models/Attendance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Attendance extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'shift_id',
        'shift_name',
        'date',
        'check_in',
        'check_out',
        'scheduled_start',
        'scheduled_end',
        'total_hours',
        'overtime_hours',
        'late_minutes',
        'grace_period_applied',
        'status',
        'source',
        'raw_data',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime:H:i:s',
        'check_out' => 'datetime:H:i:s',
        'scheduled_start' => 'datetime:H:i:s',
        'scheduled_end' => 'datetime:H:i:s',
        'total_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'late_minutes' => 'integer',
        'grace_period_applied' => 'boolean',
        'raw_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attendance) {
            if (empty($attendance->uuid)) {
                $attendance->uuid = (string) Str::uuid();
            }

            if (empty($attendance->account_id) && $attendance->employee) {
                $attendance->account_id = $attendance->employee->account_id;
            }
        });

        static::saving(function ($attendance) {
            if ($attendance->check_in && $attendance->check_out && !$attendance->shift_id) {
                $attendance->calculateHours();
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

    // Methods
    public function calculateHours()
    {
        $checkIn = \Carbon\Carbon::parse($this->check_in);
        $checkOut = \Carbon\Carbon::parse($this->check_out);

        if ($checkOut->lessThan($checkIn)) {
            $checkOut->addDay();
        }

        $this->total_hours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

        // Calculate overtime based on employee's shift or default rules
        $this->calculateOvertime();
    }

    protected function calculateOvertime()
    {
        // Get company overtime rules from config
        $account = $this->account;
        $standardHours = $account->settings['standard_working_hours'] ?? 8;

        if ($this->total_hours > $standardHours) {
            $this->overtime_hours = round($this->total_hours - $standardHours, 2);
        } else {
            $this->overtime_hours = 0;
        }
    }

    // Scopes
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePresent($query)
    {
        return $query->whereIn('status', ['present', 'late']);
    }

    public function scopeFromBiometric($query)
    {
        return $query->where('source', 'biometric');
    }

// app/Models/Attendance.php - Add shift relationship

public function shift()
{
    return $this->belongsTo(Shift::class);
}

// Add method to get employee's shift for a given date
public function getEmployeeShift($employee, $date)
{
    $employeeShift = EmployeeShift::where('employee_id', $employee->id)
        ->active($date)
        ->first();

    if ($employeeShift) {
        return $employeeShift->getShiftForDate($date);
    }

    // Return default shift for account
    return Shift::where('account_id', $employee->account_id)
        ->where('is_default', true)
        ->first();
}
}
