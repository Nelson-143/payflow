<?php
// app/Models/AttendanceLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttendanceLog extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'employee_id',
        'biometric_id',
        'log_date',
        'check_in',
        'check_out',
        'break_in',
        'break_out',
        'source',
        'raw_data',
        'device_id',
        'device_name',
        'is_processed',
        'processed_at',
        'notes'
    ];

    protected $casts = [
        'log_date' => 'date',
        'check_in' => 'datetime:H:i:s',
        'check_out' => 'datetime:H:i:s',
        'break_in' => 'datetime:H:i:s',
        'break_out' => 'datetime:H:i:s',
        'raw_data' => 'array',
        'is_processed' => 'boolean',
        'processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($log) {
            if (empty($log->uuid)) {
                $log->uuid = (string) Str::uuid();
            }

            if (empty($log->account_id) && $log->employee) {
                $log->account_id = $log->employee->account_id;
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

    // Scopes
    public function scopeUnprocessed($query)
    {
        return $query->where('is_processed', false);
    }

    public function scopeFromBiometric($query)
    {
        return $query->where('source', 'biometric');
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('log_date', $date);
    }
}
