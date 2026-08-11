<?php
// app/Models/LoanType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LoanType extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'terms_config',
        'deduction_id',
        'effective_from',
        'effective_to',
        'is_active'
    ];

    protected $casts = [
        'terms_config' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loanType) {
            if (empty($loanType->uuid)) {
                $loanType->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function deduction()
    {
        return $this->belongsTo(Deduction::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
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
    public function getMaxAmount($basicSalary)
    {
        $config = $this->terms_config;
        $maxPercentage = $config['max_amount_percentage_of_basic'] ?? 300;

        return $basicSalary * ($maxPercentage / 100);
    }
}
