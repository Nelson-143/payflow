<?php
// app/Models/Holiday.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Holiday extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'holiday_date',
        'holiday_type',
        'pay_type',
        'is_working_day',
        'is_recurring',
        'region',
        'effective_from',
        'effective_to'
    ];

    protected $casts = [
        'holiday_date' => 'date',
        'is_working_day' => 'boolean',
        'is_recurring' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($holiday) {
            if (empty($holiday->uuid)) {
                $holiday->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // Scopes
    public function scopePublic($query)
    {
        return $query->where('holiday_type', 'public');
    }

    public function scopeCompany($query)
    {
        return $query->where('holiday_type', 'company');
    }

    public function scopeForRegion($query, $region)
    {
        return $query->where('region', $region)
            ->orWhere('region', 'both');
    }

    // Helper Methods
    public function isToday()
    {
        return $this->holiday_date->isToday();
    }

    public function getPayMultiplier()
    {
        switch ($this->pay_type) {
            case 'double_pay':
                return 2;
            default:
                return 1;
        }
    }
}
