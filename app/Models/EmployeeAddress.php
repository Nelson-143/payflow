<?php
// app/Models/EmployeeAddress.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'address',
        'city',
        'region',
        'country',

    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Scopes
    public function scopeResidential($query)
    {
        return $query->where('type', 'residential');
    }

    public function scopePostal($query)
    {
        return $query->where('type', 'postal');
    }
}
