<?php
// app/Models/Deduction.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Deduction extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'category',
        'calculation_config',
        'depends_on',
        'applicability',
        'reduces_taxable_income',
        'remittance_details',
        'priority_order',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'calculation_config' => 'array',
        'depends_on' => 'array',
        'applicability' => 'array',
        'remittance_details' => 'array',
        'reduces_taxable_income' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($deduction) {
            if (empty($deduction->uuid)) {
                $deduction->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }

    public function loanTypes()
    {
        return $this->hasMany(LoanType::class);
    }

    // Scopes
    public function scopeStatutory($query)
    {
        return $query->where('category', 'statutory');
    }

    public function scopeVoluntary($query)
    {
        return $query->where('category', 'voluntary');
    }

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
    public function calculate($baseValue, $context = [])
    {
        $config = $this->calculation_config;

        switch ($config['type']) {
            case 'percentage':
                $base = $this->getBaseValue($config['base'], $context);
                $amount = $base * ($config['value'] / 100);

                if (isset($config['cap'])) {
                    $amount = min($amount, $config['cap']);
                }

                return $amount;

            case 'fixed':
                return $config['value'];

            case 'progressive':
                return $this->calculateProgressive($config['brackets'], $this->getBaseValue($config['base'], $context));

            default:
                return 0;
        }
    }

    private function getBaseValue($baseType, $context)
    {
        switch ($baseType) {
            case 'basic_salary':
                return $context['basic_salary'] ?? 0;
            case 'gross_salary':
                return $context['gross_salary'] ?? 0;
            case 'taxable_income':
                return $context['taxable_income'] ?? 0;
            default:
                return $context[$baseType] ?? 0;
        }
    }

    private function calculateProgressive($brackets, $income)
    {
        $tax = 0;
        $previousMax = 0;

        foreach ($brackets as $bracket) {
            list($min, $max, $rate) = $bracket;

            if ($income > $min) {
                $taxable = $max ? min($income, $max) - $min : $income - $min;
                $tax += $taxable * ($rate / 100);
            }

            if ($max && $income <= $max) {
                break;
            }
        }

        return $tax;
    }
}
