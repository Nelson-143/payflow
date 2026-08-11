<?php
// app/Models/PayrollDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_payroll_id',
        'salary_component_id',
        'description',
        'amount',
        'type'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function employeePayroll()
    {
        return $this->belongsTo(EmployeePayroll::class);
    }

    public function salaryComponent()
    {
        return $this->belongsTo(SalaryComponent::class);
    }

    // Scopes
    public function scopeEarnings($query)
    {
        return $query->where('type', 'earnings');
    }

    public function scopeDeductions($query)
    {
        return $query->where('type', 'deductions');
    }
}
