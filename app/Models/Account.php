<?php
// app/Models/Account.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'registration_number',
        'tax_id',
        'address',
        'phone',
        'email',
        'logo',
        'status',
        'subscription_plan',
        'region'
    ];

    protected $casts = [
        'status' => 'string',
        'region' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'settings' => 'array',
        //  'portal_enabled_at' => 'datetime',
        'portal_enabled_at' => 'datetime:Y-m-d H:i:s'
    ];

    // OR if using Laravel 9+



    protected static function boot()
    {
        parent::boot();

        static::creating(function ($account) {
            if (empty($account->uuid)) {
                $account->uuid = (string) Str::uuid();
            }
        });
    }


    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function subscription()
    {
        return $this->hasOne(AccountSubscription::class);
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function leaveTypes()
    {
        return $this->hasMany(LeaveType::class);
    }

    public function salaryComponents()
    {
        return $this->hasMany(SalaryComponent::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function configurations()
    {
        return $this->hasMany(CompanyConfiguration::class);
    }

    public function holidays()
    {
        return $this->hasMany(Holiday::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeMainland($query)
    {
        return $query->where('region', 'mainland');
    }

    public function scopeZanzibar($query)
    {
        return $query->where('region', 'zanzibar');
    }

        public function scopePortalEnabled($query)
    {
        return $query->where('portal_enabled', true);
    }

    public function scopePortalDisabled($query)
    {
        return $query->where('portal_enabled', false);
    }


// app/Models/Account.php - Add these accessors

public function getPayrollModeAttribute($value)
{
    return $value ?? ($this->settings['payroll_mode'] ?? 'manual');
}

public function getAutoPayrollDayAttribute($value)
{
    return $value ?? ($this->settings['auto_payroll_day'] ?? 25);
}

public function getPayrollReviewDeadlineDaysAttribute($value)
{
    return $value ?? ($this->settings['payroll_review_deadline_days'] ?? 3);
}

public function getAutoApprovePayrollAttribute($value)
{
    return $value ?? ($this->settings['auto_approve_payroll'] ?? false);
}

public function getAutoPayrollTimeAttribute($value)
{
    return $value ?? ($this->settings['auto_payroll_time'] ?? '00:00');
}

    public function enablePortal($userId)
    {
        $this->update([
            'portal_enabled' => true,
            'portal_enabled_at' => now(),
            'portal_enabled_by' => $userId
        ]);
    }

    public function disablePortal($userId)
    {
        $this->update([
            'portal_enabled' => false,
            'portal_enabled_at' => null,
            'portal_enabled_by' => null
        ]);
    }

    public function canHavePortalAccess()
    {
        return $this->portal_enabled;
    }

    public function getAttendanceModeAttribute()
{
    return $this->settings['attendance_mode'] ?? 'manual';
}

public function setAttendanceMode($mode)
{
    $settings = $this->settings ?? [];
    $settings['attendance_mode'] = $mode;
    $this->settings = $settings;
    $this->save();
}
}

