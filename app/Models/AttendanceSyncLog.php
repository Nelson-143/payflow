<?php
// app/Models/AttendanceSyncLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttendanceSyncLog extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    protected $table = 'attendance_sync_logs';

    protected $fillable = [
        'uuid', 'account_id', 'device_id', 'employee_id', 'sync_id',
        'check_in', 'check_out', 'raw_data', 'status', 'error_message'
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'raw_data' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });
    }

    public function device()
    {
        return $this->belongsTo(BiometricDevice::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
