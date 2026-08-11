<?php
// app/Models/EmployeeDeduction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'deduction_id',
        'custom_calculation_config',
        'total_amount',
        'remaining_balance',
        'paid_amount',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'custom_calculation_config' => 'array',
        'total_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'paid_amount' => 'decimal:2',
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

    public function deduction()
    {
        return $this->belongsTo(Deduction::class);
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

    // Helper Methods
    public function calculateMonthlyDeduction()
    {
        $config = $this->custom_calculation_config ?? $this->deduction->calculation_config;

        if ($config['type'] === 'fixed') {
            return $config['value'];
        }

        return $this->total_amount / $this->deduction->repayment_period;
    }
}
