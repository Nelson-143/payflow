<?php
// app/Models/ReportTemplate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReportTemplate extends Model
{
    use \App\Models\Concerns\BelongsToAccount;
    use HasFactory;

    // Match the exact table name from migration
    protected $table = 'report_templates';

    protected $fillable = [
        'uuid',
        'account_id',
        'name',
        'category',
        'type',
        'config',
        'filters',
        'columns',
        'sorting',
        'is_favorite',
        'is_scheduled',
        'schedule_cron'
    ];

    protected $casts = [
        'config' => 'array',
        'filters' => 'array',
        'columns' => 'array',
        'sorting' => 'array',
        'is_favorite' => 'boolean',
        'is_scheduled' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($template) {
            if (empty($template->uuid)) {
                $template->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function history()
    {
        return $this->hasMany(ReportHistory::class, 'report_template_id');
    }

    public function schedules()
    {
        return $this->hasMany(ReportSchedule::class, 'report_template_id');
    }

    // Scopes
    public function scopeFavorite($query)
    {
        return $query->where('is_favorite', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeScheduled($query)
    {
        return $query->where('is_scheduled', true);
    }
}
