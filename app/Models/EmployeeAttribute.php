<?php
// app/Models/EmployeeAttribute.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttribute extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    protected $fillable = [
         'account_id',  // ← Ensure this is here
        'employee_id',
        'attribute_key',
        'attribute_value',
        'effective_from',
        'effective_to'
    ];

    protected $casts = [
        'attribute_value' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?? now()->toDateString();

        return $query->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->where('effective_to', '>=', $date)
                  ->orWhereNull('effective_to');
            });
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('attribute_key', $key);
    }

    // Helper Methods
    public function getValue()
    {
        return $this->attribute_value;
    }

    public function isTrue()
    {
        return (bool) $this->attribute_value;
    }
}
