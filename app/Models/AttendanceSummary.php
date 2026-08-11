<?php
// app/Models/AttendanceSummary.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttendanceSummary extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'attendance_date',
        'shift_id',
        'shift_name',
        'actual_check_in',
        'actual_check_out',
        'scheduled_start',
        'scheduled_end',
        'regular_hours',
        'overtime_hours',
        'late_minutes',
        'early_departure_minutes',
        'attendance_status',
        'overtime_status',
        'total_break_minutes',
        'leave_application_id',
        'overtime_request_id',
        'processed_from'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'actual_check_in' => 'datetime:H:i:s',
        'actual_check_out' => 'datetime:H:i:s',
        'scheduled_start' => 'datetime:H:i:s',
        'scheduled_end' => 'datetime:H:i:s',
        'regular_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'processed_from' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($summary) {
            if (empty($summary->uuid)) {
                $summary->uuid = (string) Str::uuid();
            }

            if (empty($summary->account_id) && $summary->employee) {
                $summary->account_id = $summary->employee->account_id;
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

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function leaveApplication()
    {
        return $this->belongsTo(LeaveApplication::class);
    }

    public function overtimeRequest()
    {
        return $this->belongsTo(OvertimeRequest::class);
    }

    // Scopes
    public function scopePresent($query)
    {
        return $query->whereIn('attendance_status', ['present', 'late']);
    }

    public function scopeAbsent($query)
    {
        return $query->where('attendance_status', 'absent');
    }

    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('attendance_date', $year)
            ->whereMonth('attendance_date', $month);
    }

    // Helper Methods
    public function isPresent()
    {
        return in_array($this->attendance_status, ['present', 'late']);
    }

    public function isOvertime()
    {
        return $this->overtime_hours > 0;
    }
}
