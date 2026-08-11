<?php
// app/Models/Employee.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Employee extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $with = [
        'branch',
        'department',
        'position',
    ];

    protected $fillable = [
        'uuid',
        'account_id',
        'branch_id',
        'user_id',
        'department_id',
        'position_id',
        'employee_code',
        'first_name',
        'last_name',
        'other_names',
        'gender',
        'date_of_birth',
        'marital_status',
        'hire_date',
        'termination_date',
        'employment_status',
        'national_id',
        'tax_id',
        'passport_photo',
        'biometric_id'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'termination_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = ['full_name'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (empty($employee->uuid)) {
                $employee->uuid = (string) Str::uuid();
            }
        });
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name . ' ' . $this->other_names);
    }

    /**
     * Get basic salary from salary structures
     */
    public function getBasicSalaryAttribute()
    {
        if ($this->relationLoaded('salaryStructures')) {
            $basic = $this->salaryStructures->filter(function($structure) {
                return $structure->salaryComponent && $structure->salaryComponent->component_type === 'basic' && $structure->is_active;
            })->first();
            return $basic?->custom_value ?? 0;
        }

        return $this->salaryStructures()
            ->whereHas('salaryComponent', function ($q) {
                $q->where('component_type', 'basic');
            })
            ->active()
            ->first()?->custom_value ?? 0;
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function contacts()
    {
        return $this->hasMany(EmployeeContact::class);
    }

    public function addresses()
    {
        return $this->hasMany(EmployeeAddress::class);
    }

    public function bankDetails()
    {
        return $this->hasMany(EmployeeBankDetail::class);
    }

    public function salaryStructures()
    {
        return $this->hasMany(EmployeeSalaryStructure::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveApplications()
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function overtimeRequests()
    {
        return $this->hasMany(OvertimeRequest::class);
    }


    public function getEmailAttribute()
    {
        if ($this->relationLoaded('contacts')) {
            return $this->contacts->where('type', 'email')->where('is_primary', true)->first()?->value;
        }
        return $this->contacts()->where('type', 'email')->where('is_primary', true)->first()?->value;
    }

    // public function getFullNameAttribute()
    // {
    //     return trim($this->first_name . ' ' . $this->last_name);
    // }

    /**
 * Get active salary structures for this employee (with date filtering).
 */
// public function salaryStructures()
// {
//     return $this->hasMany(EmployeeSalaryStructure::class);
// }
public function activeSalaryStructures($date = null)
{
    return $this->hasMany(EmployeeSalaryStructure::class)->active($date);
}
    public function activeShift()
{
    return $this->hasOne(EmployeeShift::class)
        ->where('is_active', true)
        ->where('effective_from', '<=', now())
        ->where(function($q) {
            $q->where('effective_to', '>=', now())
              ->orWhereNull('effective_to');
        });
}

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function employeePayrolls()
    {
        return $this->hasMany(EmployeePayroll::class);
    }

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'employee_shifts')
                    ->withPivot('effective_from', 'effective_to')
                    ->withTimestamps();
    }

    public function managedDepartment()
    {
        return $this->hasOne(Department::class, 'manager_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('employment_status', 'active');
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }

    public function scopeWithBiometric($query)
    {
        return $query->whereNotNull('biometric_id');
    }

    public function scopeWithoutUser($query)
    {
        return $query->whereNull('user_id');
    }

    // Methods
    public function getCurrentShift($date = null)
    {
        $date = $date ?? now()->toDateString();

        return $this->shifts()
                    ->wherePivot('effective_from', '<=', $date)
                    ->where(function ($query) use ($date) {
                        $query->wherePivot('effective_to', '>=', $date)
                              ->orWhereNull('effective_to');
                    })
                    ->first();
    }

    public function getLeaveBalance($leaveTypeId, $year = null)
    {
        $year = $year ?? now()->year;

        return $this->leaveBalances()
                    ->where('leave_type_id', $leaveTypeId)
                    ->where('year', $year)
                    ->first();
    }
}
