<?php
// app/Models/EmployeeSalaryStructure.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalaryStructure extends Model
{
    use HasFactory;

    protected $table = 'employee_salary_structures';

    protected $fillable = [
        'employee_id',
        'salary_component_id',
        'amount',
        'custom_value',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'custom_value' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryComponent()
    {
        return $this->belongsTo(SalaryComponent::class);
    }

    // Accessor for amount (to maintain compatibility with your view)
    public function getAmountAttribute()
    {
        return $this->custom_value ?? 0;
    }

    public function setAmountAttribute($value)
    {
        $this->attributes['custom_value'] = $value;
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?? now()->toDateString();

        return $query->where('is_active', true)
            ->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->where('effective_to', '>=', $date)
                  ->orWhereNull('effective_to');
            });
    }

    public function scopeCurrent($query)
    {
        return $query->active();
    }
}
