<?php
// app/Models/SalaryComponent.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SalaryComponent extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'code',
        'description',
        'component_type',
        'is_taxable',
        'is_part_of_gross',
        'is_mandatory',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'is_part_of_gross' => 'boolean',
        'is_mandatory' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($component) {
            if (empty($component->uuid)) {
                $component->uuid = (string) Str::uuid();
            }

            // Ensure only one basic salary component per account
            if ($component->component_type === 'basic') {
                $existingBasic = self::where('account_id', $component->account_id)
                    ->where('component_type', 'basic')
                    ->where('is_active', true)
                    ->exists();

                if ($existingBasic) {
                    throw new \Exception('Only one Basic Salary component is allowed per account. Please deactivate the existing one first.');
                }
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function employeeStructures()
    {
        return $this->hasMany(EmployeeSalaryStructure::class);
    }

    // Scopes
    public function scopeBasic($query)
    {
        return $query->where('component_type', 'basic');
    }

    public function scopeAllowances($query)
    {
        return $query->where('component_type', 'allowance');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTaxable($query)
    {
        return $query->where('is_taxable', true);
    }

    public function scopePartOfGross($query)
    {
        return $query->where('is_part_of_gross', true);
    }
}
