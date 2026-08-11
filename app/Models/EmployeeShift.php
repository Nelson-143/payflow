<?php
// app/Models/EmployeeShift.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Str;

class EmployeeShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'employee_id',
        'shift_id',
        'effective_from',
        'effective_to',
        'rotation_pattern',
        'rotation_start_date',
        'is_active'
    ];

    protected static function booted(): void
    {
        static::creating(function ($assignment) {
            $assignment->uuid ??= (string) Str::uuid();
        });
    }

    protected $casts = [
        'rotation_pattern' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'rotation_start_date' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    // Scopes
    public function scopeActive($query, $date = null)
    {
        $date = $date ?? Carbon::now()->toDateString();

        return $query->where('is_active', true)
            ->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->where('effective_to', '>=', $date)
                  ->orWhereNull('effective_to');
            });
    }

    // Helper Methods
    public function getShiftForDate($date)
    {
        if ($this->shift->shift_type === 'rotating' && $this->rotation_pattern) {
            $rotation = $this->rotation_pattern;
            $startDate = Carbon::parse($this->rotation_start_date ?? $this->effective_from);
            $daysSinceStart = Carbon::parse($date)->diffInDays($startDate);
            $patternIndex = $daysSinceStart % count($rotation);
            $patternName = $rotation[$patternIndex];

            // Find the shift with matching name/pattern
            $patternShift = Shift::where('account_id', $this->shift->account_id)
                ->where(function ($query) use ($patternName) {
                    $query->where('name', $patternName)
                        ->orWhere('code', $patternName);
                })
                ->where('is_active', true)
                ->first();

            return $patternShift ?? $this->shift;
        }

        return $this->shift;
    }
}
