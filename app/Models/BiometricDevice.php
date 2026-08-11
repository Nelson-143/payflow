<?php
// app/Models/BiometricDevice.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BiometricDevice extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'device_name',
        'device_type',
        'ip_address',
        'port',
        'db_type',
        'db_host',
        'db_port',
        'db_name',
        'api_key',
        'db_user',
        'db_password',
        'db_table_prefix',
        'serial_number',
        'api_key',
        'sync_frequency',
        'last_sync_at',
        'is_active'
    ];

    protected $casts = [
        'last_sync_at' => 'datetime',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $hidden = [
        'db_password'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($device) {
            if (empty($device->uuid)) {
                $device->uuid = (string) Str::uuid();
            }
            if (empty($device->api_key)) {
                $device->api_key = Str::random(40);
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function syncLogs()
    {
        return $this->hasMany(AttendanceSyncLog::class);
    }

    // Accessors
    public function getDbPasswordAttribute($value)
    {
        return decrypt($value);
    }

    public function setDbPasswordAttribute($value)
    {
        $this->attributes['db_password'] = encrypt($value);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helper Methods
    public function getApiUrlAttribute()
    {
        return url('/api/biometric');
    }
}
