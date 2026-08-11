<?php
// app/Models/Contribution.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Contribution extends Model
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
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($contribution) {
            if (empty($contribution->uuid)) {
                $contribution->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // Scopes
    public function scopeStatutory($query)
    {
        return $query->where('category', 'statutory');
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

        if ($config['type'] === 'percentage') {
            $base = $this->getBaseValue($config['base'], $context);
            $amount = $base * ($config['value'] / 100);

            if (isset($config['cap'])) {
                $amount = min($amount, $config['cap']);
            }

            return $amount;
        }

        if ($config['type'] === 'fixed') {
            return $config['value'];
        }

        return 0;
    }

    private function getBaseValue($baseType, $context)
    {
        switch ($baseType) {
            case 'basic_salary':
                return $context['basic_salary'] ?? 0;
            case 'gross_salary':
                return $context['gross_salary'] ?? 0;
            case 'wage_bill':
                return $context['wage_bill'] ?? 0;
            default:
                return $context[$baseType] ?? 0;
        }
    }
}
